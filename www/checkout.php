<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db.php";
require_once "stripe_config.php";

if (empty($_SESSION["kosarica"])) {
    header("Location: merchandise.php");
    exit;
}

// Pridobi izdelke iz baze
$ids = array_keys($_SESSION["kosarica"]);
$placeholders = implode(",", array_fill(0, count($ids), "?"));

$stmt = $pdo->prepare(
    "SELECT idIzdelek, naziv, cena
     FROM Izdelek
     WHERE idIzdelek IN ($placeholders) AND aktiven = 1"
);
$stmt->execute($ids);
$izdelki = $stmt->fetchAll();

if (empty($izdelki)) {
    header("Location: kosarica.php");
    exit;
}

$skupaj = 0;
$lineItems = [];

foreach ($izdelki as $izdelek) {
    $id = (int)$izdelek["idIzdelek"];
    $kolicina = (int)($_SESSION["kosarica"][$id] ?? 0);

    if ($kolicina < 1 || $kolicina > 99) {
        continue;
    }

    $cena = (float)$izdelek["cena"];
    $skupaj += $cena * $kolicina;

    $lineItems[] = [
    "price_data" => [
        "currency" => "eur",
        "product_data" => [
            "name" => $izdelek["naziv"],
            "metadata" => [
                "product_id" => (string)$id
            ]
        ],
        "unit_amount" => (int)round($cena * 100)
    ],
    "quantity" => $kolicina
];
}

// Začni Stripe plačilo
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (empty($lineItems)) {
        die("Your cart is empty.");
    }

    try {
        $session = \Stripe\Checkout\Session::create([
    "line_items" => $lineItems,
    "mode" => "payment",

    "metadata" => [
        "user_id" => (string)($_SESSION["uporabnik_id"] ?? "")
    ],

    "success_url" => "http://127.0.0.1:8000/uspeh.php?session_id={CHECKOUT_SESSION_ID}",
    "cancel_url" => "http://127.0.0.1:8000/preklic.php"
]);

        header("Location: " . $session->url);
        exit;

    } catch (Exception $e) {
        error_log($e->getMessage());
        $napaka = "Payment could not be started. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Oracle Red Bull Racing</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navigacija.php"; ?>

<section class="checkout-section">

    <h1>CHECKOUT</h1>
    <p class="checkout-subtitle">Review your order before payment.</p>

    <?php if (isset($napaka)): ?>
        <p class="checkout-error">
            <?= htmlspecialchars($napaka) ?>
        </p>
    <?php endif; ?>

    <div class="checkout-container">

        <div class="checkout-products">

            <h2>YOUR ORDER</h2>

            <?php foreach ($izdelki as $izdelek): ?>

                <?php
                $id = (int)$izdelek["idIzdelek"];
                $kolicina = (int)($_SESSION["kosarica"][$id] ?? 0);
                ?>

                <div class="checkout-item">
                    <div>
                        <h3><?= htmlspecialchars($izdelek["naziv"]) ?></h3>
                        <p>Quantity: <?= $kolicina ?></p>
                    </div>

                    <strong>
                        <?= number_format(
                            $izdelek["cena"] * $kolicina,
                            2, ",", "."
                        ) ?> €
                    </strong>
                </div>

            <?php endforeach; ?>

            <div class="checkout-total">
                <span>TOTAL</span>
                <strong>
                    <?= number_format($skupaj, 2, ",", ".") ?> €
                </strong>
            </div>

            <form method="POST">
                <button type="submit" class="stripe-button">
                    PAY WITH STRIPE
                </button>
            </form>

            <a href="kosarica.php" class="back-cart">
                BACK TO CART
            </a>

        </div>

    </div>

</section>

<?php include "footer.php"; ?>

</body>
</html>
