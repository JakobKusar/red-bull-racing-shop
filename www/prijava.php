<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in | Red Bull Racing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="logo">
            <a href="index.php">
                <img src="slike/logo.avif" alt="Oracle Red Bull Racing">
            </a>
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="clothing.html">Clothing</a>
            <a href="accessories.html">Accessories</a>
            <a href="figures.html">FunkoPOP!</a>
            <a href="team.html">Our Team</a>
            <a href="registracija.php" class="signin-btn">Sign in</a>
            <a href="prijava.php" class="signin-btn">
            Login
            </a>
        </nav>
    </header>

    <main class="signin-container">

        <h1>WELCOME BACK</h1>
        <p>Log in to your Oracle Red Bull Racing account.</p>

        <?php if (isset($_GET["napaka"])): ?>
            <div class="login-error" role="alert">
                Incorrect email address or password.
                Please try again.
            </div>
        <?php endif; ?>

        <form action="prijava_obdelava.php" method="POST">

            <label for="eposta">Email address</label>
            <input
                type="email"
                id="eposta"
                name="eposta"
                maxlength="80"
                autocomplete="email"
                required
            >

            <label for="geslo">Password</label>
            <input
                type="password"
                id="geslo"
                name="geslo"
                autocomplete="current-password"
                required
            >

            <button type="submit">LOG IN</button>

        </form>

        <p class="register-link">
            Don't have an account?
            <a href="registracija.php">Create account</a>
        </p>

    </main>