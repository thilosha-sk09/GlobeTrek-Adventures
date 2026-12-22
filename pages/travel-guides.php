<?php

$pageTitle = "Travel Guides | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET TRAVEL GUIDES
   ========================================= */

$guideQuery = "
    SELECT
        guide_id,
        title,
        category,
        content,
        image,
        author,
        published_date
    FROM travel_guides
    WHERE status = 'published'
    ORDER BY guide_id ASC
";

$guideResult = $conn->query($guideQuery);


/* =========================================
   GUIDE IMAGES
   ========================================= */

$guideImages = [
    1 => "tour.g-01.jpg",
    2 => "tour.g-02.jpg",
    3 => "tour.g-03.jpg",
    4 => "tour.g-04.jpg",
    5 => "tour.g-05.jpg",
    6 => "tour.g-06.jpg"
];

?>

<main>

    <section class="travel-guides-page">

        <div class="container">


            <!-- =========================
                 PAGE HEADER
                 ========================= -->

            <div class="travel-guides-header">

                <p class="section-tagline">
                    TRAVEL GUIDES
                </p>

                <h1>
                    Travel Better, Explore More
                </h1>

                <p>
                    Useful tips and local insights to help you
                    prepare for your Sri Lankan adventure.
                </p>

            </div>


            <!-- =========================
                 GUIDE CARDS
                 ========================= -->

            <div class="travel-guides-grid">

                <?php if ($guideResult && $guideResult->num_rows > 0): ?>

                    <?php while ($guide = $guideResult->fetch_assoc()): ?>


                        <?php

                        $guideId = (int) $guide["guide_id"];

                        $guideImage = $guideImages[$guideId]
                            ?? "tour.g-01.jpg";

                        ?>


                        <article class="guide-card">


                            <!-- GUIDE IMAGE -->

                            <div class="guide-image">

                                <img
                                    src="../assets/images/<?php echo $guideImage; ?>"
                                    alt="<?php echo htmlspecialchars($guide["title"]); ?>"
                                >

                            </div>


                            <!-- GUIDE CONTENT -->

                            <div class="guide-content">

                                <span class="guide-category">

                                    <?php
                                    echo htmlspecialchars(
                                        $guide["category"]
                                    );
                                    ?>

                                </span>


                                <h2>

                                    <?php
                                    echo htmlspecialchars(
                                        $guide["title"]
                                    );
                                    ?>

                                </h2>


                                <p>

                                    <?php
                                    echo htmlspecialchars(
                                        $guide["content"]
                                    );
                                    ?>

                                </p>


                                <a
                                    href="guide-details.php?id=<?php echo $guideId; ?>"
                                    class="gt-btn gt-btn-primary"
                                >
                                    Read Guide →

                                </a>

                            </div>


                        </article>


                    <?php endwhile; ?>


                <?php else: ?>

                    <p>
                        No travel guides are currently available.
                    </p>

                <?php endif; ?>


            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>