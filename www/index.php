<?php
session_start();

require_once "db.php";

// Pridobimo aktivne izdelke iz podatkovne baze
$sql = "SELECT
            i.idIzdelek,
            i.naziv,
            i.opis,
            i.cena,
            k.naziv AS kategorija
        FROM Izdelek i
        INNER JOIN Kategorija k
            ON i.Kategorija_idKategorija = k.idKategorija
        WHERE i.aktiven = 1
        ORDER BY i.idIzdelek DESC
        LIMIT 4";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$izdelki = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include "navigacija.php"; ?>

    <section class="hero">

        <img src="slike/hero.jpg" alt="Red Bull Racing" class="hero-image">

        <div class="hero-content">
            <h1>BUILT TO RACE</h1>
            <p>"Every second counts. Every race matters."</p>
            <a href="accessories.php" class="hero-button">EXPLORE FAN COLLECTION</a>
        </div>

    </section>

<!-- FEATURED PRODUCTS -->

<section class="featured-section">

    <div class="section-heading">
        <p class="section-subtitle">OFFICIAL TEAM COLLECTION</p>
        <h2>FEATURED PRODUCTS</h2>
        <p>Discover the latest Oracle Red Bull Racing merchandise.</p>
    </div>

    <div class="product-grid">

        <?php foreach ($izdelki as $izdelek): ?>

            <div class="product-card">

                <div class="product-image">
                    <img
                        src="slike/izdelki/izdelek-<?= (int)$izdelek['idIzdelek'] ?>.jpg"
                        alt="<?= htmlspecialchars($izdelek['naziv']) ?>"
                        loading="lazy"
                    >

                    <span class="product-tag">
                        OFFICIAL COLLECTION
                    </span>
                </div>

                <div class="product-info">

                    <p class="product-category">
                        <?= htmlspecialchars($izdelek['kategorija']) ?>
                    </p>

                    <h3>
                        <?= htmlspecialchars($izdelek['naziv']) ?>
                    </h3>

                    <p class="product-description">
                        <?= htmlspecialchars($izdelek['opis']) ?>
                    </p>

                    <div class="product-bottom">

                        <span class="product-price">
                            <?= number_format((float)$izdelek['cena'], 2, ',', '.') ?> €
                        </span>

                        <a href="merchandise.php" class="product-button">
                            VIEW PRODUCT
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>
    <div class="merchandise-button">
    <a href="merchandise.php">EXPLORE ALL MERCHANDISE</a>
</div>
    

</section>


<!-- TEAM SECTION -->

<section class="team-section">

    <div class="team-image">
        <img src="slike/team.jpg"
             alt="Oracle Red Bull Racing Team"
             loading="lazy">
    </div>

    <div class="team-content">

        <p class="section-subtitle">MORE THAN A TEAM</p>

        <h2>BUILT ON<br>PERFORMANCE.</h2>

        <p>
            Driven by passion, precision and the pursuit of perfection.
            Discover the team behind Oracle Red Bull Racing and
            the people who make every race possible.
        </p>

        <a href="team.php" class="hero-button">
            MEET THE TEAM
        </a>

    </div>

</section>


</section>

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