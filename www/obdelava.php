<link rel="stylesheet" href="style.css">
<?php

require_once "db.php";

// Preverimo, ali je bil obrazec poslan
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registracija.php");
    exit;
}

// Pridobimo podatke iz obrazca
$ime = trim($_POST["ime"] ?? "");
$priimek = trim($_POST["priimek"] ?? "");
$eposta = trim($_POST["eposta"] ?? "");
$geslo = $_POST["geslo"] ?? "";

// Preverimo prazna polja
if (
    $ime === "" ||
    $priimek === "" ||
    $eposta === "" ||
    $geslo === ""
) {
    die("Napaka: Izpolni vsa polja!");
}

// Preverimo dolzino podatkov
if (mb_strlen($ime) > 50 || mb_strlen($priimek) > 50) {
    die("Napaka: Ime ali priimek je predolg!");
}

if (strlen($eposta) > 80) {
    die("Napaka: E-postni naslov je predolg!");
}

// Preverimo e-postni naslov
if (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
    die("Napaka: E-postni naslov ni veljaven!");
}

// Preverimo geslo
if (strlen($geslo) < 8) {
    die("Napaka: Geslo mora imeti vsaj 8 znakov!");
}

try {

    // Preverimo, ali e-postni naslov ze obstaja
    $sql = "SELECT idKupec
            FROM Uporabnik
            WHERE eposta = :eposta";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":eposta" => $eposta
    ]);

    if ($stmt->fetch()) {
        die("Ta e-postni naslov je ze registriran!");
    }

    // Zavarujemo geslo
    $hashGeslo = password_hash($geslo, PASSWORD_DEFAULT);

    // Vstavimo novega uporabnika
    $sql = "INSERT INTO Uporabnik
            (ime, priimek, eposta, geslo)
            VALUES
            (:ime, :priimek, :eposta, :geslo)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":ime" => $ime,
        ":priimek" => $priimek,
        ":eposta" => $eposta,
        ":geslo" => $hashGeslo
    ]);

    // Uspešna registracija
    ?>

    <div class="success-container">
    <div class="success-box">

        <div class="success-icon">✓</div>

        <h1>REGISTRATION SUCCESSFUL!</h1>

        <p>Your account has been created successfully.</p>

        <a href="index.php" class="home-btn">BACK TO HOME</a>

    </div>
</div>

    <?php

} catch (PDOException $e) {

    // Napako zapisemo v dnevnik streznika
    error_log("Registration error: " . $e->getMessage());

    if ($e->getCode() == "23000") {
        echo "Ta e-postni naslov je ze registriran ali pa podatki kršijo omejitev v bazi.";
    } else {
        echo "Registracija ni uspela. Preveri strukturo tabele Uporabnik.";
    }

}

?>