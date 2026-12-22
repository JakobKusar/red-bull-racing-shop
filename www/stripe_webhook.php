
<?php
require_once "db.php";
require_once "stripe_config.php";

// Preberi Stripe obvestilo
$payload = file_get_contents("php://input");
$signature = $_SERVER["HTTP_STRIPE_SIGNATURE"] ?? "";

try {
    $event = \Stripe\Webhook::constructEvent(
        $payload,
        $signature,
        $stripeWebhookSecret
    );
} catch (Exception $e) {
    http_response_code(400);
    exit("Invalid webhook signature.");
}

// Obdelujemo samo uspešno zaključena plačila
if ($event->type !== "checkout.session.completed") {
    http_response_code(200);
    exit("Event ignored.");
}

$session = $event->data->object;

if ($session->payment_status !== "paid") {
    http_response_code(200);
    exit("Payment not completed.");
}

try {
    $pdo->beginTransaction();

    // Prepreči podvojeno obdelavo istega dogodka
    $stmt = $pdo->prepare(
        "INSERT INTO StripeDogodek (event_id) VALUES (?)"
    );
    $stmt->execute([$event->id]);

    // Pridobi posamezne izdelke iz Stripe seje
    $lineItems = \Stripe\Checkout\Session::allLineItems(
        $session->id,
        ["expand" => ["data.price.product"]]
    );

    // ID prijavljenega kupca; gostujoči nakup ostane NULL
    $userId = $session->metadata->user_id ?? "";

    if ($userId === "" || !ctype_digit((string)$userId)) {
        $userId = null;
    } else {
        $userId = (int)$userId;
    }

    $znesek = number_format(
        $session->amount_total / 100,
        2,
        ".",
        ""
    );

    // Ustvari naročilo
    $stmt = $pdo->prepare(
        "INSERT INTO `Naročilo`
        (datum_narocila, status, znesek, Uporabnik_idKupec)
        VALUES (NOW(), 'Plačano', ?, ?)"
    );

    $stmt->execute([$znesek, $userId]);

    $narociloId = $pdo->lastInsertId();

    // Shrani posamezne izdelke naročila
    foreach ($lineItems->data as $item) {

        $product = $item->price->product;
        $productId = $product->metadata->product_id ?? null;

        if (!$productId || !ctype_digit((string)$productId)) {
            throw new Exception("Product ID missing from Stripe metadata.");
        }

        $kolicina = (int)$item->quantity;
        $cena = number_format(
            $item->price->unit_amount / 100,
            2,
            ".",
            ""
        );

        $stmt = $pdo->prepare(
            "INSERT INTO PostavkaNarocila
            (Naročilo_idNaročilo, Izdelek_idIzdelek, kolicina, cena)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $narociloId,
            (int)$productId,
            $kolicina,
            $cena
        ]);
    }

    $pdo->commit();

    http_response_code(200);
    echo "Order successfully saved.";

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Stripe lahko isti dogodek pošlje večkrat
    if ($e->getCode() === "23000") {
        http_response_code(200);
        exit("Event already processed.");
    }

    error_log($e->getMessage());
    http_response_code(500);
    echo "Database error.";

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());
    http_response_code(500);
    echo "Webhook processing failed.";
}
