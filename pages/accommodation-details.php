<?php

session_start();

$pageTitle = "Accommodation Details | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET ACCOMMODATION ID
   ========================================= */

$accommodationId = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;


/* =========================================
   GET ACCOMMODATION DETAILS
   ========================================= */

$accommodationQuery = "
    SELECT
        a.*,
        d.name AS destination_name,
        d.location AS destination_location
    FROM accommodations a
    LEFT JOIN destinations d
        ON a.destination_id = d.destination_id
    WHERE a.accommodation_id = ?
      AND a.status = 'available'
    LIMIT 1
";

$stmt = $conn->prepare($accommodationQuery);

$stmt->bind_param("i", $accommodationId);

$stmt->execute();

$accommodationResult = $stmt->get_result();

$accommodation = $accommodationResult->fetch_assoc();

$stmt->close();


/* =========================================
   ACCOMMODATION NOT FOUND
   ========================================= */

if (!$accommodation) {

    echo '
    <div style="
        padding:120px 20px;
        text-align:center;
        background:#f7f5ef;
        min-height:60vh;
    ">

        <h2>Accommodation not found.</h2>

        <p>
            The accommodation you are looking for is unavailable.
        </p>

        <a href="accommodations.php">
            Back to Accommodation
        </a>

    </div>
    ';

    require_once "../includes/footer.php";

    exit;
}

?>


<main>

    <!-- =========================================
         ACCOMMODATION DETAILS
         ========================================= -->

    <section class="accommodation-details">

        <div class="container">

            <div class="accommodation-details-container">


                <!-- =========================================
                     IMAGE
                     ========================================= -->

                <div class="accommodation-details-image">

                    <img
                        src="../assets/images/<?php echo htmlspecialchars($accommodation['image']); ?>"
                        alt="<?php echo htmlspecialchars($accommodation['name']); ?>"
                    >

                </div>


                <!-- =========================================
                     INFORMATION
                     ========================================= -->

                <div class="accommodation-details-content">

                    <p class="accommodation-details-type">

                        <?php
                        echo htmlspecialchars(
                            $accommodation['accommodation_type']
                        );
                        ?>

                    </p>


                    <h1>

                        <?php
                        echo htmlspecialchars(
                            $accommodation['name']
                        );
                        ?>

                    </h1>


                    <p class="accommodation-details-location">

                        <?php
                        echo htmlspecialchars(
                            $accommodation['destination_name']
                        );
                        ?>

                        <?php if (!empty($accommodation['destination_location'])): ?>

                            ·
                            <?php
                            echo htmlspecialchars(
                                $accommodation['destination_location']
                            );
                            ?>

                        <?php endif; ?>

                    </p>


                    <!-- =========================================
                         RATING
                         ========================================= -->

                    <div class="accommodation-details-rating">

                        <span>★</span>

                        <?php
                        echo htmlspecialchars(
                            $accommodation['rating']
                        );
                        ?>

                        <span class="rating-text">
                            Guest Rating
                        </span>

                    </div>


                    <!-- =========================================
                         PRICE
                         ========================================= -->

                    <div class="accommodation-details-price">

                        <span>From</span>

                        <strong>

                            LKR
                            <?php
                            echo number_format(
                                $accommodation['price_per_night']
                            );
                            ?>

                        </strong>

                        <span>/ night</span>

                    </div>


                    <!-- =========================================
                         DESCRIPTION
                         ========================================= -->

                    <div class="accommodation-details-block">

                        <h2>
                            About this stay
                        </h2>

                        <p>

                            <?php
                            echo htmlspecialchars(
                                $accommodation['description']
                            );
                            ?>

                        </p>

                    </div>


                    <!-- =========================================
                         AMENITIES
                         ========================================= -->

                    <div class="accommodation-details-block">

                        <h2>
                            Amenities
                        </h2>

                        <p>

                            <?php
                            echo htmlspecialchars(
                                $accommodation['amenities']
                            );
                            ?>

                        </p>

                    </div>


                    <!-- =========================================
                         ACTIONS
                         ========================================= -->

                    <div class="accommodation-details-actions">

                        <a
                            href="accommodations.php"
                            class="gt-btn gt-btn-secondary"
                        >
                            ← Back to Stays
                        </a>

                        <?php if (isset($_SESSION["user_id"])): ?>

    <a href="booking.php?accommodation_id=<?php echo $accommodation['accommodation_id']; ?>"
       class="gt-btn gt-btn-primary">
        Plan Your Trip →
    </a>

<?php else: ?>

    <a href="login.php?redirect=<?php echo urlencode('booking.php?accommodation_id=' . $accommodation['accommodation_id']); ?>"
       class="gt-btn gt-btn-primary">
        Plan Your Trip →
    </a>

<?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>