<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$pageTitle = "Trip Created | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="customize-success-page">

        <div class="container">

            <div class="customize-success-card">

                <div class="success-icon">
                    ✓
                </div>

                <p class="section-tagline">
                    TRIP PLANNER
                </p>

                <h1>
                    Your Trip Has Been Created!
                </h1>

                <p>
                    Your customised Sri Lankan journey has been
                    saved successfully. You can continue exploring
                    GlobeTrek or review your trip details later.
                </p>

                <div class="success-actions">

                    <a
                        href="destinations.php"
                        class="gt-btn gt-btn-primary"
                    >
                        Explore Destinations
                    </a>

                    <a
                        href="my-bookings.php"
                        class="gt-btn gt-btn-secondary"
                    >
                        My Bookings
                    </a>

                </div>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>