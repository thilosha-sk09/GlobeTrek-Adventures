<?php

$pageTitle = "Destinations | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET DESTINATIONS
   ========================================= */

$destinationQuery = "
    SELECT
        destination_id,
        name,
        description,
        image
    FROM destinations
    ORDER BY destination_id ASC
";

$destinationResult = $conn->query($destinationQuery);

?>


<main>

    <section class="destinations-page">

        <div class="container">

            <!-- PAGE HEADER -->

            <div class="destinations-header">

                <p class="section-tagline">
                    EXPLORE SRI LANKA
                </p>

                <h1>
                    Discover Sri Lanka
                </h1>

                <p>
                    From ancient heritage sites and misty mountains
                    to golden beaches and vibrant cities, explore
                    destinations worth discovering with GlobeTrek Adventures.
                </p>

            </div>


            <!-- DESTINATION GRID -->

            <div class="destinations-page-grid">

                <?php if ($destinationResult && $destinationResult->num_rows > 0): ?>

                    <?php while ($destination = $destinationResult->fetch_assoc()): ?>

                        <article class="destination-page-card">

                            <div class="destination-page-image">

                                <img
                                    src="../assets/images/<?php echo htmlspecialchars($destination["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($destination["name"]); ?>"
                                >

                            </div>


                            <div class="destination-page-content">

                                <h2>
                                    <?php echo htmlspecialchars($destination["name"]); ?>
                                </h2>

                                <p>
                                    <?php echo htmlspecialchars($destination["description"]); ?>
                                </p>

                                <a
                                    href="tour-packages.php?destination_id=<?php echo $destination["destination_id"]; ?>"
                                    class="gt-btn gt-btn-primary"
                                >
                                    Explore Packages →
                                </a>

                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="no-destinations">

                        <h2>
                            No destinations available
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