
<?php
// Seja se zažene v glavni datoteki strani.
?>

<header>
    <a href="index.php" class="logo">
        <img src="slike/logo.avif" alt="Oracle Red Bull Racing Logo">
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="merchandise.php">Merchandise</a>
        <a href="team.php">Our Team</a>

        <?php if (isset($_SESSION["uporabnik_id"])): ?>

            <span class="user-welcome">
                Hello, <?= htmlspecialchars($_SESSION["ime"], ENT_QUOTES, "UTF-8") ?>
            </span>

            <a href="odjava.php" class="signin-btn">
                Log out
            </a>

        <?php else: ?>

            <a href="registracija.php" class="signin-btn">
                Sign in
            </a>

            <a href="prijava.php" class="signin-btn">
                Log in
            </a>

        <?php endif; ?>
        <a href="kosarica.php" class="cart-nav">
    <span class="cart-icon">🛒</span>
    <span>Cart</span>
</a>
    </nav>
</header>
