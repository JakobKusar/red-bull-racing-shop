<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Red Bull Racing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>

        <div class="logo">
            <a href="index.php" class="logo">
            <img src="slike/logo.avif" alt="Oracle Red Bull Racing">
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="clothing.html">Clothing</a>
            <a href="accessories.html">Accessories</a>
            <a href="funkopop.html">FunkoPOP!</a>
            <a href="team.html">Our Team</a>
            <a href="registracija.php" class="signin-btn">Sign in</a>
            <a href="prijava.php" class="signin-btn">
            Login
            </a>
        </nav>
    </header>

    <main class="signin-container">

        <h1>CREATE ACCOUNT</h1>
        <p>Join the Oracle Red Bull Racing community.</p>

        <form action="obdelava.php" method="POST">

            <label for="ime">First name</label>
            <input type="text" id="ime" name="ime" required>

            <label for="priimek">Last name</label>
            <input type="text" id="priimek" name="priimek" required>

            <label for="eposta">Email address</label>
            <input type="email" id="eposta" name="eposta" required>

            <label for="geslo">Password</label>
            <input type="password" id="geslo" name="geslo"
                   minlength="8" required>

            <button type="submit">CREATE ACCOUNT</button>

        </form>

    </main>
    

</body>
</html>