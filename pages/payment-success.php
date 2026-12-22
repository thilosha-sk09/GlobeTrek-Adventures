<?php

session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}

require_once "../config/database.php";

$pageTitle = "Payment Successful | GlobeTrek Adventures";

$userId = (int) $_SESSION["user_id"];

$bookingId = isset($_GET["booking_id"])
    ? (int) $_GET["booking_id"]
    : 0;


/* =========================================
   GET PAYMENT / BOOKING DETAILS
   ========================================= */

$booking = null;

$query = "
    SELECT
        b.booking_id,
        b.travel_date,
        b.number_of_travellers,
        b.total_amount,
        b.payment_status,

        tp.package_name,

        a.name AS accommodation_name

    FROM bookings b

    LEFT JOIN tour_packages tp
        ON b.package_id = tp.package_id

    LEFT JOIN accommodations a
        ON b.accommodation_id = a.accommodation_id

    WHERE b.booking_id = ?
      AND b.user_id = ?
    LIMIT 1
";

$stmt = $conn->prepare($query);

$stmt->bind_param(
    "ii",
    $bookingId,
    $userId
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $booking = $result->fetch_assoc();

}

$stmt->close();

require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="payment-success-page">

        <div class="container">

            <div class="payment-success-card">

                <div class="payment-success-icon">
                    ✓
                </div>

                <p class="section-tagline">
                    PAYMENT COMPLETE
                </p>

                <h1>
                    Payment Successful!
                </h1>

                <p>
                    Your payment has been recorded successfully.
                    Your GlobeTrek journey is now ready for confirmation.
                </p>


                <?php if ($booking): ?>

                    <div class="payment-success-details">

                        <div>
                            <span>Booking</span>
                            <strong>
                                #<?php echo $booking["booking_id"]; ?>
                            </strong>
                        </div>

                        <div>
                            <span>Journey</span>

                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    !empty($booking["package_name"])
                                    ? $booking["package_name"]
                                    : $booking["accommodation_name"]
                                );

                                ?>

                            </strong>

                        </div>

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

                        <div>
                            <span>Amount Paid</span>

                            <strong>
                                LKR
                                <?php
                                echo number_format(
                                    $booking["total_amount"]
                                );
                                ?>
                            </strong>

                        </div>

                    </div>

                <?php endif; ?>


                <div class="payment-success-actions">

                    <a
                        href="my-bookings.php"
                        class="gt-btn gt-btn-primary"
                    >
                        View My Bookings
                    </a>

                    <a
                        href="../index.php"
                        class="gt-btn gt-btn-secondary"
                    >
                        Back to Home
                    </a>

                </div>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>