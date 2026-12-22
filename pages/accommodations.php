<?php

$pageTitle = "Accommodation | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET ACCOMMODATIONS
   ========================================= */

$accommodationQuery = "
    SELECT
        a.*,
        d.name AS destination_name
    FROM accommodations a
    LEFT JOIN destinations d
        ON a.destination_id = d.destination_id
    WHERE a.status = 'available'
    ORDER BY a.accommodation_id ASC
";

$accommodationResult = $conn->query($accommodationQuery);

?>

<main>

    <!-- =========================================
         ACCOMMODATION HEADER
         ========================================= -->

    <section class="accommodation-page">

        <div class="container">

            <div class="accommodation-header">

                <p class="section-tagline">
                    STAY YOUR WAY
                </p>

                <h1>
                    Comfortable stays across Sri Lanka.
                </h1>

                <p>
                    Discover carefully selected accommodation options
                    to make your Sri Lankan journey comfortable and memorable.
                </p>

            </div>


            <!-- =========================================
                 ACCOMMODATION GRID
                 ========================================= -->

            <div class="accommodation-grid">

                <?php if ($accommodationResult && $accommodationResult->num_rows > 0): ?>

                    <?php while ($accommodation = $accommodationResult->fetch_assoc()): ?>

                        <article class="accommodation-card">

                            <!-- IMAGE -->

                            <div class="accommodation-image">

                                <img
                                    src="../assets/images/<?php echo htmlspecialchars($accommodation['image']); ?>"
                                    alt="<?php echo htmlspecialchars($accommodation['name']); ?>"
                                >

                                <span class="accommodation-type">

                                    <?php echo htmlspecialchars($accommodation['accommodation_type']); ?>

                                </span>

                            </div>


                            <!-- CONTENT -->

                            <div class="accommodation-content">

                                <p class="accommodation-location">

                                    <?php echo htmlspecialchars($accommodation['destination_name']); ?>

                                </p>

                                <h2>

                                    <?php echo htmlspecialchars($accommodation['name']); ?>

                                </h2>


                                <!-- Rating -->

                                <div class="accommodation-rating">

                                    <span>★</span>

                                    <?php echo htmlspecialchars($accommodation['rating']); ?>

                                </div>


                                <!-- Description -->

                                <p class="accommodation-description">

                                    <?php echo htmlspecialchars($accommodation['description']); ?>

                                </p>


                                <!-- Bottom -->

                                <div class="accommodation-bottom">

                                    <div>

                                        <span class="price-label">
                                            From
                                        </span>

                                        <strong>

                                            LKR
                                            <?php echo number_format($accommodation['price_per_night']); ?>

                                        </strong>

                                        <span class="price-night">
                                            / night
                                        </span>

                                    </div>


                                    <a
                                        href="accommodation-details.php?id=<?php echo $accommodation['accommodation_id']; ?>"
                                        class="accommodation-link"
                                    >
                                        View Details →
                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p>
                        No accommodation options are currently available.
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>