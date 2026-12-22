<?php

session_start();

require_once "db.php";

// Preverimo, ali je bil obrazec poslan
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: prijava.php");
    exit;
}

// Pridobimo podatke iz obrazca
$eposta = trim($_POST["eposta"] ?? "");
$geslo = $_POST["geslo"] ?? "";

// Preverimo prazna polja
if ($eposta === "" || $geslo === "") {
    header("Location: prijava.php?napaka=1");
    exit;
}

// Preverimo veljavnost e-postnega naslova
if (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
    header("Location: prijava.php?napaka=1");
    exit;
}

try {

    // Poiščemo uporabnika v podatkovni bazi
    $sql = "SELECT idKupec, ime, priimek, eposta, geslo
            FROM Uporabnik
            WHERE eposta = :eposta";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":eposta" => $eposta
    ]);

    $uporabnik = $stmt->fetch();

    // Preverimo, ali uporabnik obstaja in ali je geslo pravilno
    if (!$uporabnik || !password_verify($geslo, $uporabnik["geslo"])) {
        header("Location: prijava.php?napaka=1");
        exit;
    }

    // Obnovimo ID seje zaradi varnosti
    session_regenerate_id(true);

    // Shranimo podatke uporabnika v sejo
    $_SESSION["uporabnik_id"] = $uporabnik["idKupec"];
    $_SESSION["ime"] = $uporabnik["ime"];
    $_SESSION["priimek"] = $uporabnik["priimek"];
    $_SESSION["eposta"] = $uporabnik["eposta"];

    // Uspešna prijava
    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    // Napako zabeležimo v dnevnik strežnika
    error_log("Login error: " . $e->getMessage());

    die("Pri prijavi je prišlo do napake. Poskusi znova.");

}

?>