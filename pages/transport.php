<?php

$pageTitle = "Transport | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET TRANSPORT SERVICES
   ========================================= */

$transportQuery = "
    SELECT
        transport_id,
        service_name,
        transport_type,
        description,
        price_per_day,
        capacity,
        features,
        image
    FROM transport_services
    WHERE status = 'available'
    ORDER BY transport_id ASC
";

$transportResult = $conn->query($transportQuery);


/* =========================================
   TRANSPORT IMAGES
   ========================================= */

$transportImages = [
    "tp1.jpg",
    "tp2.jpg",
    "tp3.jpg",
    "tp4.jpg",
    "tp5.jpg",
    "tp6.jpg"
];

$transportImageIndex = 0;

?>


<main>

    <section class="transport-page">

        <div class="container">


            <!-- =========================
                 PAGE HEADER
                 ========================= -->

            <div class="transport-header">

                <p class="section-tagline">
                    TRAVEL COMFORTABLY
                </p>

                <h1>
                    Transport for Your Journey
                </h1>

                <p>
                    Choose convenient and comfortable transportation
                    options to make travelling around Sri Lanka easier.
                </p>

            </div>


            <!-- =========================
                 TRANSPORT GRID
                 ========================= -->

            <div class="transport-grid">

                <?php if ($transportResult && $transportResult->num_rows > 0): ?>


                    <?php while ($transport = $transportResult->fetch_assoc()): ?>


                        <?php

                        /*
                         * Assign images in order:
                         * tp1 → first transport
                         * tp2 → second transport
                         * tp3 → third transport
                         * etc.
                         */

                        $transportImage =
                            $transportImages[$transportImageIndex]
                            ?? "tp1.jpg";

                        $transportImageIndex++;

                        ?>


                        <article class="transport-card">


                            <!-- =========================
                                 IMAGE
                                 ========================= -->

                            <div class="transport-image">

                                <img
                                    src="../assets/images/Transport/<?php echo $transportImage; ?>"
                                    alt="<?php echo htmlspecialchars($transport["service_name"]); ?>"
                                >

                            </div>


                            <!-- =========================
                                 CONTENT
                                 ========================= -->

                            <div class="transport-content">


                                <span class="transport-type">

                                    <?php
                                    echo htmlspecialchars(
                                        $transport["transport_type"]
                                    );
                                    ?>

                                </span>


                                <h2>

                                    <?php
                                    echo htmlspecialchars(
                                        $transport["service_name"]
                                    );
                                    ?>

                                </h2>


                                <p>

                                    <?php
                                    echo htmlspecialchars(
                                        $transport["description"]
                                    );
                                    ?>

                                </p>


                                <!-- TRANSPORT INFO -->

                                <div class="transport-info">


                                    <div>

                                        <span>
                                            Capacity
                                        </span>

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $transport["capacity"]
                                            );
                                            ?>

                                            Travellers

                                        </strong>

                                    </div>


                                    <div>

                                        <span>
                                            Price
                                        </span>

                                        <strong>

                                            LKR
                                            <?php
                                            echo number_format(
                                                $transport["price_per_day"]
                                            );
                                            ?>

                                            / Day

                                        </strong>

                                    </div>


                                </div>


                                <!-- FEATURES -->

                                <div class="transport-features">

                                    <?php

                                    $features = explode(
                                        ",",
                                        $transport["features"]
                                    );

                                    ?>


                                    <?php foreach ($features as $feature): ?>

                                        <span>

                                            <?php
                                            echo htmlspecialchars(
                                                trim($feature)
                                            );
                                            ?>

                                        </span>

                                    <?php endforeach; ?>

                                </div>


                                <!-- SELECT TRANSPORT -->

                                <a
                                    href="transport-details.php?id=<?php echo (int) $transport["transport_id"]; ?>"
                                    class="gt-btn gt-btn-primary"
                                >

                                    Select Transport →

                                </a>


                            </div>

                        </article>


                    <?php endwhile; ?>


                <?php else: ?>


                    <div class="no-transport">

                        <h2>
                            No transport services available
                        </h2>

                        <p>
                            Please check back again soon.
                        </p>

                    </div>


                <?php endif; ?>


            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>