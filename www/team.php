<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Our Team | Oracle Red Bull Racing</title>

    <meta name="description" content="Discover the people, passion and performance behind Oracle Red Bull Racing.">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include "navigacija.php"; ?>


    <!-- TEAM HERO -->

    <section class="team-hero">

        <img src="slike/team.jpg"
             alt="Oracle Red Bull Racing Formula One Team"
             class="team-hero-image">

        <div class="team-hero-content">

            <p>ORACLE RED BULL RACING</p>
            <h1>MORE THAN<br>A TEAM.</h1>
            <span>UNITED BY SPEED. DRIVEN BY PERFORMANCE.</span>
        </div>

    </section>

    <!-- INTRODUCTION -->

    <section class="team-intro">
        <div class="team-intro-text">
            <p class="team-label">WHO WE ARE</p>

            <h2>BUILT TO<br>PUSH LIMITS.</h2>
            <p>
                Oracle Red Bull Racing is driven by a relentless
                desire to innovate, compete and achieve excellence.
                From the engineering behind every component to
                the precision of every pit stop, every member
                of the team plays an important role in the pursuit
                of success.
            </p>
            <p>
                United by ambition and a passion for racing,
                we constantly challenge ourselves to go further
                and push the boundaries of Formula One.
            </p>

        </div>

        <div class="team-intro-image">

            <img src="slike/hero.jpg"
                 alt="Oracle Red Bull Racing team members"
                 loading="lazy">

        </div>

    </section>


    <!-- OUR PEOPLE -->

    <section class="team-people">

        <div class="team-section-heading">

            <p class="team-label">THE PEOPLE BEHIND THE PERFORMANCE</p>

            <h2>MEET THE TEAM</h2>

            <p>
                Success on the track starts with the people behind it.
            </p>

        </div>


        <div class="team-people-grid">


            <!-- DRIVERS -->

            <div class="team-person-card">

                <div class="team-person-image">

                    <img src="slike/drivers.jpg"
                         alt="Formula One racing drivers"
                         loading="lazy">

                </div>

                <div class="team-person-info">

                    <span>ON THE TRACK</span>

                    <h3>THE DRIVERS</h3>

                    <p>
                        The faces of the team. Focus, determination
                        and precision define every lap and every race.
                    </p>

                </div>

            </div>


            <!-- ENGINEERS -->

            <div class="team-person-card">

                <div class="team-person-image">

                    <img src="slike/engineers.jpg"
                         alt="Formula One engineers working"
                         loading="lazy">

                </div>

                <div class="team-person-info">

                    <span>BEHIND THE TECHNOLOGY</span>

                    <h3>THE ENGINEERS</h3>

                    <p>
                        Innovation and technical excellence help
                        transform data, ideas and technology into
                        performance on the track.
                    </p>

                </div>

            </div>


            <!-- PIT CREW -->

            <div class="team-person-card">

                <div class="team-person-image">

                    <img src="slike/pitcrew.jpg"
                         alt="Oracle Red Bull Racing pit crew"
                         loading="lazy">

                </div>

                <div class="team-person-info">

                    <span>EVERY SECOND COUNTS</span>

                    <h3>THE PIT CREW</h3>

                    <p>
                        Speed, teamwork and perfect coordination.
                        Every movement matters when every second counts.
                    </p>

                </div>

            </div>


        </div>

    </section>


    <!-- RACING PHILOSOPHY -->

    <section class="team-philosophy">

        <div class="team-philosophy-image">

            <img src="slike/car.jpg"
                 alt="Oracle Red Bull Racing Formula One car"
                 loading="lazy">

        </div>

        <div class="team-philosophy-content">

            <p class="team-label">OUR PHILOSOPHY</p>

            <h2>NEVER<br>STAND STILL.</h2>

            <p>
                In Formula One, standing still means falling behind.

                We believe in constant improvement, bold thinking
                and the courage to take on new challenges.
                Every detail matters. Every decision counts.
            </p>

            <p>
                This is what drives us forward, on and off the track.
            </p>

            <a href="merchandise.php" class="team-shop-button">
                SHOP OFFICIAL MERCHANDISE
            </a>

        </div>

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

</body>
</html>
