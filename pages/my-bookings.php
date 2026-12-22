<?php

session_start();


/* =========================================
   LOGIN CHECK
   ========================================= */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


require_once "../config/database.php";

$pageTitle = "My Bookings | GlobeTrek Adventures";

require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET USER BOOKINGS
   ========================================= */

$userId = (int) $_SESSION["user_id"];


$bookingQuery = "
    SELECT
        b.booking_id,
        b.travel_date,
        b.number_of_travellers,
        b.total_amount,
        b.booking_status,
        b.payment_status,
        b.special_requests,
        b.booked_at,

        /* Tour package details */
        tp.package_name,
        tp.package_type,
        tp.duration_days,
        tp.image AS package_image,

        /* Accommodation details */
        a.name AS accommodation_name,
        a.accommodation_type,
        a.image AS accommodation_image,

        /* Destination */
        COALESCE(d1.name, d2.name) AS destination_name

    FROM bookings b

    LEFT JOIN tour_packages tp
        ON b.package_id = tp.package_id

    LEFT JOIN accommodations a
        ON b.accommodation_id = a.accommodation_id

    LEFT JOIN destinations d1
        ON tp.destination_id = d1.destination_id

    LEFT JOIN destinations d2
        ON a.destination_id = d2.destination_id

    WHERE b.user_id = ?

    ORDER BY b.booked_at DESC
";


$stmt = $conn->prepare($bookingQuery);

$stmt->bind_param("i", $userId);

$stmt->execute();

$bookingResult = $stmt->get_result();

?>


<main>

    <section class="my-bookings-page">

        <div class="container">


            <!-- =========================================
                 PAGE HEADER
                 ========================================= -->

            <div class="my-bookings-header">

                <p class="section-tagline">
                    YOUR JOURNEYS
                </p>

                <h1>
                    My Bookings
                </h1>

                <p>
                    View and manage your GlobeTrek journeys.
                </p>

            </div>


            <?php if ($bookingResult->num_rows > 0): ?>


                <!-- =========================================
                     BOOKING LIST
                     ========================================= -->

                <div class="booking-list">


                    <?php while ($booking = $bookingResult->fetch_assoc()): ?>


                        <?php

                        /* =========================================
                           IDENTIFY BOOKING TYPE
                           ========================================= */

                        $isAccommodation =
                            !empty($booking["accommodation_name"]);

                        if ($isAccommodation) {

                            $displayName =
                                $booking["accommodation_name"];

                            $displayType =
                                $booking["accommodation_type"];

                            $displayImage =
                                $booking["accommodation_image"];

                        } else {

                            $displayName =
                                $booking["package_name"];

                            $displayType =
                                $booking["package_type"];

                            $displayImage =
                                $booking["package_image"];

                        }

                        ?>


                        <article class="my-booking-card">


                            <!-- IMAGE -->

                            <div class="my-booking-image">

                                <img
                                    src="../assets/images/<?php echo htmlspecialchars($displayImage); ?>"
                                    alt="<?php echo htmlspecialchars($displayName); ?>"
                                >

                            </div>


                            <!-- CONTENT -->

                            <div class="my-booking-content">


                                <div class="my-booking-top">

                                    <div>

                                        <p class="my-booking-type">

                                            <?php if ($isAccommodation): ?>

                                                Accommodation

                                            <?php else: ?>

                                                Tour Package

                                            <?php endif; ?>

                                        </p>


                                        <h2>

                                            <?php echo htmlspecialchars($displayName); ?>

                                        </h2>


                                        <p class="my-booking-location">

                                            <?php echo htmlspecialchars($booking["destination_name"]); ?>

                                        </p>

                                    </div>


                                    <!-- BOOKING STATUS -->

                                    <span class="booking-status
                                        <?php echo strtolower($booking["booking_status"]); ?>">

                                        <?php echo htmlspecialchars($booking["booking_status"]); ?>

                                    </span>

                                </div>


                                <!-- DETAILS -->

                                <div class="my-booking-details">


                                    <!-- TRAVEL DATE -->

                                    <div>

                                        <span>Travel Date</span>

                                        <strong>

                                            <?php
                                            echo date(
                                                "d M Y",
                                                strtotime($booking["travel_date"])
                                            );
                                            ?>

                                        </strong>

                                    </div>


                                    <!-- TRAVELLERS -->

                                    <div>

                                        <span>Travellers</span>

                                        <strong>

                                            <?php echo htmlspecialchars($booking["number_of_travellers"]); ?>

                                        </strong>

                                    </div>


                                    <!-- DURATION / TYPE -->

                                    <div>

                                        <span>

                                            <?php if ($isAccommodation): ?>

                                                Stay Type

                                            <?php else: ?>

                                                Duration

                                            <?php endif; ?>

                                        </span>


                                        <strong>

                                            <?php if ($isAccommodation): ?>

                                                <?php echo htmlspecialchars($displayType); ?>

                                            <?php else: ?>

                                                <?php echo htmlspecialchars($booking["duration_days"]); ?>
                                                Days

                                            <?php endif; ?>

                                        </strong>

                                    </div>


                                    <!-- TOTAL -->

                                    <div>

                                        <span>Total</span>

                                        <strong>

                                            LKR
                                            <?php echo number_format($booking["total_amount"]); ?>

                                        </strong>

                                    </div>


                                </div>


                                <!-- PAYMENT STATUS -->

                                <div class="my-booking-footer">

    <span>
        Payment:
        <strong>
            <?php echo htmlspecialchars($booking["payment_status"]); ?>
        </strong>
    </span>

    <span>
        Booking #<?php echo $booking["booking_id"]; ?>
    </span>

    <?php if ($booking["payment_status"] === "pending"): ?>

        <a
            href="payment.php"
            class="booking-pay-link"
        >
            Pay Now →
        </a>

    <?php endif; ?>

</div>


                            </div>


                        </article>


                    <?php endwhile; ?>


                </div>


            <?php else: ?>


                <!-- =========================================
                     NO BOOKINGS
                     ========================================= -->

                <div class="no-bookings">

                    <div class="no-bookings-icon">
                        ✈
                    </div>

                    <h2>
                        No journeys yet
                    </h2>

                    <p>
                        You haven't made any bookings yet.
                        Start exploring Sri Lanka and plan your next adventure.
                    </p>

                    <a
                        href="tour-packages.php"
                        class="gt-btn gt-btn-primary">

                        Explore Tour Packages

                    </a>

                </div>


            <?php endif; ?>


        </div>

    </section>

</main>


<?php

$stmt->close();

require_once "../includes/footer.php";

?>