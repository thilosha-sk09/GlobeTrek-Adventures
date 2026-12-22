<?php

$pageTitle = "Travel Guide | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET GUIDE ID
   ========================================= */

$guideId = isset($_GET["id"])
    ? (int) $_GET["id"]
    : 0;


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


/* =========================================
   GET GUIDE DETAILS
   ========================================= */

$guide = null;

if ($guideId > 0) {

    $guideQuery = "
        SELECT
            tg.guide_id,
            tg.title,
            tg.category,
            tg.content,
            tg.image,
            tg.author,
            tg.published_date,
            d.name AS destination_name
        FROM travel_guides tg
        LEFT JOIN destinations d
            ON tg.destination_id = d.destination_id
        WHERE tg.guide_id = ?
          AND tg.status = 'published'
        LIMIT 1
    ";

    $stmt = $conn->prepare($guideQuery);

    $stmt->bind_param("i", $guideId);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $guide = $result->fetch_assoc();
    }

    $stmt->close();
}


/* =========================================
   GUIDE NOT FOUND
   ========================================= */

if (!$guide) {

    header("Location: travel-guides.php");
    exit;

}


/* =========================================
   SELECT GUIDE IMAGE
   ========================================= */

$guideImage = $guideImages[$guideId]
    ?? "tour.g-01.jpg";

?>

<main>

    <section class="guide-details-page">

        <div class="container">

            <!-- BACK LINK -->

            <a
                href="travel-guides.php"
                class="guide-back-link"
            >
                ← Back to Travel Guides
            </a>


            <!-- GUIDE HEADER -->

            <div class="guide-details-header">

                <span class="guide-category">

                    <?php echo htmlspecialchars($guide["category"]); ?>

                </span>

                <h1>

                    <?php echo htmlspecialchars($guide["title"]); ?>

                </h1>

                <div class="guide-meta">

                    <span>
                        By <?php echo htmlspecialchars($guide["author"]); ?>
                    </span>

                    <?php if (!empty($guide["published_date"])): ?>

                        <span>
                            <?php
                            echo date(
                                "d M Y",
                                strtotime($guide["published_date"])
                            );
                            ?>
                        </span>

                    <?php endif; ?>


                    <?php if (!empty($guide["destination_name"])): ?>

                        <span>
                            <?php echo htmlspecialchars($guide["destination_name"]); ?>
                        </span>

                    <?php endif; ?>

                </div>

            </div>


            <!-- GUIDE IMAGE -->

            <div class="guide-details-image">

                <img
                    src="../assets/images/<?php echo $guideImage; ?>"
                    alt="<?php echo htmlspecialchars($guide["title"]); ?>"
                >

            </div>


            <!-- GUIDE CONTENT -->

            <article class="guide-details-content">

                <?php echo nl2br(htmlspecialchars($guide["content"])); ?>

            </article>


            <!-- BOTTOM LINK -->

            <div class="guide-details-bottom">

                <a
                    href="travel-guides.php"
                    class="gt-btn gt-btn-primary"
                >
                    Explore More Guides →
                </a>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>