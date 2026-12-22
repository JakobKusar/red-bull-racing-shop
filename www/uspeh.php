
<?php
session_start();
require_once "stripe_config.php";

$placiloPotrjeno = false;

if (!empty($_GET["session_id"])) {
    try {
        $stripeSession = \Stripe\Checkout\Session::retrieve(
            $_GET["session_id"]
        );

        $placiloPotrjeno =
            $stripeSession->payment_status === "paid";

    } catch (Exception $e) {
        error_log($e->getMessage());
    }
}

if ($placiloPotrjeno) {
    $_SESSION["kosarica"] = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Result | Oracle Red Bull Racing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navigacija.php"; ?>

<section class="payment-result">
    <?php if ($placiloPotrjeno): ?>
        <h1>PAYMENT SUCCESSFUL!</h1>
        <p>Thank you for your order. Your payment was successful.</p>
    <?php else: ?>
        <h1>PAYMENT NOT CONFIRMED</h1>
        <p>Your payment has not yet been confirmed. Please contact us if you were charged.</p>
    <?php endif; ?>

    <a href="merchandise.php">CONTINUE SHOPPING</a>
</section>

<?php include "footer.php"; ?>

</body>
</html>
