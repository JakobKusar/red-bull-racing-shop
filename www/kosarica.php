<?php
session_start();
require_once "db.php";

// Inicializacija košarice
if (!isset($_SESSION["kosarica"])) {
    $_SESSION["kosarica"] = [];
}

// Dodajanje izdelka
if (isset($_POST["dodaj"])) {
    $id = (int)$_POST["idIzdelek"];
    $kolicina = max(1, (int)($_POST["kolicina"] ?? 1));

    $stmt = $pdo->prepare(
        "SELECT idIzdelek FROM Izdelek WHERE idIzdelek = ? AND aktiven = 1"
    );
    $stmt->execute([$id]);

    if ($stmt->fetch()) {
        $_SESSION["kosarica"][$id] =
            ($_SESSION["kosarica"][$id] ?? 0) + $kolicina;
    }

    header("Location: kosarica.php");
    exit;
}

// Odstranjevanje izdelka
if (isset($_GET["odstrani"])) {
    $id = (int)$_GET["odstrani"];
    unset($_SESSION["kosarica"][$id]);

    header("Location: kosarica.php");
    exit;
}

// Posodobitev količin
if (isset($_POST["posodobi"])) {
    foreach ($_POST["kolicine"] as $id => $kolicina) {
        $id = (int)$id;
        $kolicina = (int)$kolicina;

        if ($kolicina <= 0) {
            unset($_SESSION["kosarica"][$id]);
        } else {
            $_SESSION["kosarica"][$id] = min($kolicina, 99);
        }
    }

    header("Location: kosarica.php");
    exit;
}

// Pridobitev izdelkov iz baze
$izdelki = [];
$skupaj = 0;

if (!empty($_SESSION["kosarica"])) {
    $ids = array_keys($_SESSION["kosarica"]);
    $placeholders = implode(",", array_fill(0, count($ids), "?"));

    $stmt = $pdo->prepare(
        "SELECT idIzdelek, naziv, cena
         FROM Izdelek
         WHERE idIzdelek IN ($placeholders) AND aktiven = 1"
    );

    $stmt->execute($ids);
    $izdelki = $stmt->fetchAll();

    foreach ($izdelki as $izdelek) {
        $skupaj += $izdelek["cena"] *
            $_SESSION["kosarica"][$izdelek["idIzdelek"]];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Oracle Red Bull Racing</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navigacija.php"; ?>

<section class="cart-section">

    <h1>YOUR SHOPPING CART</h1>

    <?php if (empty($izdelki)): ?>

        <div class="cart-empty">
            <h2>Your cart is empty</h2>
            <p>Discover our official team collection.</p>
            <a href="merchandise.php">CONTINUE SHOPPING</a>
        </div>

    <?php else: ?>

        <form method="POST">

            <?php foreach ($izdelki as $izdelek): ?>

                <div class="cart-item">

                    <img
                        src="slike/izdelki/izdelek-<?= (int)$izdelek["idIzdelek"] ?>.jpg"
                        alt="<?= htmlspecialchars($izdelek["naziv"]) ?>"
                    >

                    <div class="cart-details">
                        <h3><?= htmlspecialchars($izdelek["naziv"]) ?></h3>

                        <p>
                            <?= number_format((float)$izdelek["cena"], 2, ",", ".") ?> €
                        </p>

                        <label>
                            Quantity:
                            <input
                                type="number"
                                name="kolicine[<?= (int)$izdelek["idIzdelek"] ?>]"
                                value="<?= (int)$_SESSION["kosarica"][$izdelek["idIzdelek"]] ?>"
                                min="0"
                                max="99"
                            >
                        </label>

                        <a href="kosarica.php?odstrani=<?= (int)$izdelek["idIzdelek"] ?>">
                            REMOVE
                        </a>
                    </div>

                </div>

            <?php endforeach; ?>

            <button type="submit" name="posodobi" class="cart-update">
                UPDATE CART
            </button>

        </form>

        <div class="cart-total">
            <h2>
                TOTAL: <?= number_format($skupaj, 2, ",", ".") ?> €
            </h2>

            <a href="checkout.php" class="cart-checkout">
                PROCEED TO CHECKOUT
            </a>
        </div>

    <?php endif; ?>

</section>



</body>
</html>