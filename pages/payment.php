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

$pageTitle = "Payment | GlobeTrek Adventures";

$userId = (int) $_SESSION["user_id"];

$successMessage = "";
$errorMessage = "";


/* =========================================
   PROCESS PAYMENT
   ========================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bookingId = (int) ($_POST["booking_id"] ?? 0);

    $paymentMethod = trim($_POST["payment_method"] ?? "");

    $transactionReference =
        trim($_POST["transaction_reference"] ?? "");


    /* GET BOOKING */

    $bookingQuery = "
        SELECT
            booking_id,
            total_amount,
            payment_status
        FROM bookings
        WHERE booking_id = ?
          AND user_id = ?
        LIMIT 1
    ";

    $stmt = $conn->prepare($bookingQuery);

    $stmt->bind_param(
        "ii",
        $bookingId,
        $userId
    );

    $stmt->execute();

    $bookingResult = $stmt->get_result();

    $booking = $bookingResult->fetch_assoc();

    $stmt->close();


    if (!$booking) {

        $errorMessage = "Booking not found.";

    } elseif ($booking["payment_status"] !== "pending") {

        $errorMessage = "This booking has already been processed.";

    } elseif ($paymentMethod === "") {

        $errorMessage = "Please select a payment method.";

    } elseif ($transactionReference === "") {

        $errorMessage = "Please enter a transaction reference.";

    } else {


        /* INSERT PAYMENT */

        $insertPayment = "
            INSERT INTO payments
            (
                booking_id,
                transaction_reference,
                amount,
                payment_method,
                payment_status,
                paid_at
            )
            VALUES (?, ?, ?, ?, 'successful', NOW())
        ";

        $stmt = $conn->prepare($insertPayment);

        $amount = (float) $booking["total_amount"];

        

        /* Correct parameter binding */
        $stmt->bind_param(
            "isds",
            $bookingId,
            $transactionReference,
            $amount,
            $paymentMethod
        );


        if ($stmt->execute()) {

            $stmt->close();


            /* UPDATE BOOKING PAYMENT STATUS */

            $updateBooking = "
                UPDATE bookings
                SET payment_status = 'paid'
                WHERE booking_id = ?
                  AND user_id = ?
            ";

            $stmt = $conn->prepare($updateBooking);

            $stmt->bind_param(
                "ii",
                $bookingId,
                $userId
            );

            $stmt->execute();

            $stmt->close();


            header(
                "Location: payment-success.php?booking_id="
                . $bookingId
            );

            exit;

        } else {

            $errorMessage =
                "Unable to process the payment. Please try again.";

            $stmt->close();

        }

    }

}


/* =========================================
   GET PENDING BOOKINGS
   ========================================= */

$bookingQuery = "
    SELECT
        b.booking_id,
        b.travel_date,
        b.number_of_travellers,
        b.total_amount,
        b.booking_status,
        b.payment_status,

        tp.package_name,
        tp.image AS package_image,

        a.name AS accommodation_name,
        a.image AS accommodation_image,

        COALESCE(
            d1.name,
            d2.name
        ) AS destination_name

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
      AND b.payment_status = 'pending'

    ORDER BY b.booked_at DESC
";

$stmt = $conn->prepare($bookingQuery);

$stmt->bind_param(
    "i",
    $userId
);

$stmt->execute();

$bookingResult = $stmt->get_result();


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="payment-page">

        <div class="container">

            <div class="payment-header">

                <p class="section-tagline">
                    SECURE PAYMENT
                </p>

                <h1>
                    Complete Your Payment
                </h1>

                <p>
                    Select your booking and payment method
                    to complete your GlobeTrek journey.
                </p>

            </div>


            <?php if ($errorMessage !== ""): ?>

                <div class="payment-error">

                    <?php echo htmlspecialchars($errorMessage); ?>

                </div>

            <?php endif; ?>


            <?php if ($bookingResult->num_rows > 0): ?>


                <div class="payment-layout">


                    <!-- PAYMENT FORM -->

                    <div class="payment-card">

                        <form method="POST">


                            <div class="payment-form-group">

                                <label for="booking_id">
                                    Select Booking
                                </label>

                                <select
                                    name="booking_id"
                                    id="booking_id"
                                    required
                                >

                                    <option value="">
                                        Select your booking
                                    </option>

                                    <?php while ($booking = $bookingResult->fetch_assoc()): ?>

                                        <?php

                                        $bookingName =
                                            !empty($booking["package_name"])
                                            ? $booking["package_name"]
                                            : $booking["accommodation_name"];

                                        ?>

                                        <option
                                            value="<?php echo $booking["booking_id"]; ?>"
                                        >

                                            Booking #<?php echo $booking["booking_id"]; ?>

                                            -
                                            <?php echo htmlspecialchars($bookingName); ?>

                                            -
                                            LKR
                                            <?php echo number_format($booking["total_amount"]); ?>

                                        </option>

                                    <?php endwhile; ?>

                                </select>

                            </div>


                            <div class="payment-form-group">

                                <label for="payment_method">
                                    Payment Method
                                </label>

                                <select
                                    name="payment_method"
                                    id="payment_method"
                                    required
                                >

                                    <option value="">
                                        Select payment method
                                    </option>

                                    <option value="online_payment">
                                        Online Payment
                                    </option>

                                    <option value="bank_transfer">
                                        Bank Transfer
                                    </option>

                                    <option value="cash">
                                        Cash
                                    </option>

                                </select>

                            </div>


                            <div class="payment-form-group">

                                <label for="transaction_reference">
                                    Transaction Reference
                                </label>

                                <input
                                    type="text"
                                    name="transaction_reference"
                                    id="transaction_reference"
                                    placeholder="Enter payment reference"
                                    required
                                >

                                <small>
                                    For demonstration, enter a reference such as
                                    GT-2026-001.
                                </small>

                            </div>


                            <button
                                type="submit"
                                class="gt-btn gt-btn-primary"
                            >
                                Complete Payment →
                            </button>


                        </form>

                    </div>


                    <!-- PAYMENT INFO -->

                    <div class="payment-info-card">

                        <p class="payment-info-label">
                            GLOBETREK
                        </p>

                        <h2>
                            Simple & Secure
                        </h2>

                        <p>
                            Your booking payment is recorded securely
                            and linked to your GlobeTrek booking.
                        </p>

                        <div class="payment-info-item">

                            <strong>
                                Payment Status
                            </strong>

                            <span>
                                Pending
                            </span>

                        </div>

                        <div class="payment-info-item">

                            <strong>
                                Available Methods
                            </strong>

                            <span>
                                Online Payment, Bank Transfer, Cash
                            </span>

                        </div>

                    </div>


                </div>


            <?php else: ?>


                <div class="no-payment">

                    <h2>
                        No Pending Payments
                    </h2>

                    <p>
                        You don't have any bookings waiting for payment.
                    </p>

                    <a
                        href="tour-packages.php"
                        class="gt-btn gt-btn-primary"
                    >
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