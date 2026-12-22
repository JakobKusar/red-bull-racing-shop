<?php
session_start();
require_once "db.php";

$iskanje = trim($_GET["iskanje"] ?? "");
$kategorija = $_GET["kategorija"] ?? "";
$razvrsti = $_GET["razvrsti"] ?? "najnovejse";

$sortOptions = [
    "najnovejse" => "i.idIzdelek DESC",
    "ime" => "i.naziv ASC",
    "cena_nizka" => "i.cena ASC",
    "cena_visoka" => "i.cena DESC"
];

$orderBy = $sortOptions[$razvrsti] ?? $sortOptions["najnovejse"];

// Kategorije
$kategorije = $pdo->query(
    "SELECT * FROM Kategorija ORDER BY naziv ASC"
)->fetchAll();

// Izdelki
$sql = "SELECT i.idIzdelek, i.naziv, i.opis, i.cena,
               k.naziv AS kategorija
        FROM Izdelek i
        LEFT JOIN Kategorija k
        ON i.Kategorija_idKategorija = k.idKategorija
        WHERE i.aktiven = 1";

$params = [];

if ($iskanje !== "") {
    $sql .= " AND i.naziv LIKE :iskanje";
    $params[":iskanje"] = "%" . $iskanje . "%";
}

if ($kategorija !== "" && ctype_digit($kategorija)) {
    $sql .= " AND i.Kategorija_idKategorija = :kategorija";
    $params[":kategorija"] = (int)$kategorija;
}

$sql .= " ORDER BY " . $orderBy;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$izdelki = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Merchandise | Oracle Red Bull Racing</title>

    <meta name="description" content="Discover the official Oracle Red Bull Racing merchandise collection.">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navigacija.php"; ?>

<!-- HERO -->
<section class="merch-hero">
    <div>
        <p>ORACLE RED BULL RACING</p>
        <h1>OFFICIAL MERCHANDISE</h1>
        <span>SHOW YOUR PASSION. WEAR THE TEAM.</span>
    </div>
</section>

<!-- MERCHANDISE -->
<section class="merch-shop">

    <div class="merch-heading">
        <p>OFFICIAL TEAM COLLECTION</p>
        <h2>ALL MERCHANDISE</h2>
        <span>Discover the official Oracle Red Bull Racing collection.</span>
    </div>

    <!-- FILTERS -->
    <form method="GET" action="merchandise.php" class="merch-filters">

        <input
            type="text"
            name="iskanje"
            placeholder="Search products..."
            value="<?= htmlspecialchars($iskanje) ?>"
        >

        <select name="kategorija">
            <option value="">All categories</option>

            <?php foreach ($kategorije as $kat): ?>
                <option
                    value="<?= (int)$kat["idKategorija"] ?>"
                    <?= $kategorija == $kat["idKategorija"] ? "selected" : "" ?>
                >
                    <?= htmlspecialchars($kat["naziv"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="razvrsti">
            <option value="najnovejse" <?= $razvrsti == "najnovejse" ? "selected" : "" ?>>
                Latest products
            </option>

            <option value="ime" <?= $razvrsti == "ime" ? "selected" : "" ?>>
                Name A-Z
            </option>

            <option value="cena_nizka" <?= $razvrsti == "cena_nizka" ? "selected" : "" ?>>
                Price: Low to High
            </option>

            <option value="cena_visoka" <?= $razvrsti == "cena_visoka" ? "selected" : "" ?>>
                Price: High to Low
            </option>
        </select>

        <button type="submit">FILTER</button>

        <a href="merchandise.php" class="reset-filter">RESET</a>

    </form>

    <div class="merch-results">
        <?= count($izdelki) ?> PRODUCTS FOUND
    </div>

    <!-- PRODUCT GRID -->
    <div class="product-grid">

        <?php if (count($izdelki) > 0): ?>

            <?php foreach ($izdelki as $izdelek): ?>

                <article class="product-card">

                    <div class="product-image">

                        <span class="product-badge">OFFICIAL COLLECTION</span>

                        <img
                            src="slike/izdelki/izdelek-<?= (int)$izdelek["idIzdelek"] ?>.jpg"
                            alt="<?= htmlspecialchars($izdelek["naziv"]) ?>"
                            loading="lazy"
                        >

                    </div>

                    <div class="product-info">

                        <p class="product-category">
                            <?= htmlspecialchars($izdelek["kategorija"] ?? "Merchandise") ?>
                        </p>

                        <h3><?= htmlspecialchars($izdelek["naziv"]) ?></h3>

                        <p class="product-description">
                            <?= htmlspecialchars($izdelek["opis"]) ?>
                        </p>

                        <div class="product-bottom">
                            <strong>
                                <?= number_format((float)$izdelek["cena"], 2, ",", ".") ?> €
                            </strong>
                
                        </div>
                        <form action="kosarica.php" method="POST">
                            <input type="hidden" name="idIzdelek"
                                value="<?= (int)$izdelek["idIzdelek"] ?>">

                            <input type="hidden" name="kolicina" value="1">

                            <button type="submit" name="dodaj" class="add-cart">
                                ADD TO CART
                            </button>
                        </form>
                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="no-products">
                <h3>No products found</h3>
                <p>Try changing your search or category filter.</p>
                <a href="merchandise.php">SHOW ALL PRODUCTS</a>
            </div>

        <?php endif; ?>

    </div>

</section>

<!-- FOOTER -->
<footer>

    <div class="footer-logo">
        <a href="index.php">
            <img src="slike/logo.avif" alt="Oracle Red Bull Racing">
        </a>
    </div>

    <div class="footer-column">
        <h3>EXPLORE</h3>
        <a href="index.php">Home</a>
        <a href="merchandise.php">Merchandise</a>
        <a href="team.php">Our Team</a>
    </div>

    <div class="footer-column">
        <h3>CUSTOMER SUPPORT</h3>
        <a href="#">Contact Us</a>
        <a href="#">Shipping & Returns</a>
        <a href="#">FAQ</a>
    </div>

    <div class="footer-column">
        <h3>FOLLOW THE TEAM</h3>
        <a href="#">Instagram</a>
        <a href="#">Facebook</a>
        <a href="#">YouTube</a>
    </div>

    <div class="footer-bottom">
        <p>© 2026 Oracle Red Bull Racing Fan Store. All rights reserved.</p>
    </div>

</footer>

</body>
</html>
