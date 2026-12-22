<?php

session_start();


/* =========================================
   STAFF LOGIN CHECK
   ========================================= */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}

if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "staff"
) {

    header("Location: ../index.php");
    exit;

}


require_once "../config/database.php";

$pageTitle = "Manage Bookings | GlobeTrek Adventures";

$message = "";


/* =========================================
   UPDATE BOOKING STATUS
   ========================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bookingId = (int) ($_POST["booking_id"] ?? 0);
    $newStatus = $_POST["booking_status"] ?? "";

    $allowedStatuses = [
        "pending",
        "confirmed",
        "cancelled",
        "completed"
    ];


    if (
        $bookingId > 0 &&
        in_array($newStatus, $allowedStatuses, true)
    ) {

        $stmt = $conn->prepare("
            UPDATE bookings
            SET booking_status = ?
            WHERE booking_id = ?
        ");

        $stmt->bind_param(
            "si",
            $newStatus,
            $bookingId
        );

        if ($stmt->execute()) {

            $message = "Booking status updated successfully.";

        } else {

            $message = "Unable to update booking status.";

        }

        $stmt->close();

    }

}


/* =========================================
   GET BOOKINGS
   ========================================= */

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

        u.full_name,
        u.email,
        u.phone,

        tp.package_name,

        a.name AS accommodation_name,

        COALESCE(
            d1.name,
            d2.name
        ) AS destination_name

    FROM bookings b

    INNER JOIN users u
        ON b.user_id = u.user_id

    LEFT JOIN tour_packages tp
        ON b.package_id = tp.package_id

    LEFT JOIN accommodations a
        ON b.accommodation_id = a.accommodation_id

    LEFT JOIN destinations d1
        ON tp.destination_id = d1.destination_id

    LEFT JOIN destinations d2
        ON a.destination_id = d2.destination_id

    ORDER BY b.booked_at DESC

";

$bookingResult = $conn->query($bookingQuery);


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="staff-bookings-page">

        <div class="staff-bookings-hero">

            <div class="container">

                <p class="section-tagline">
                    STAFF MANAGEMENT
                </p>

                <h1>
                    Manage Customer Bookings
                </h1>

                <p>
                    Review bookings, confirm journeys and keep
                    customer travel arrangements up to date.
                </p>

            </div>

        </div>


        <div class="container">


            <?php if ($message !== ""): ?>

                <div class="staff-booking-message">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php endif; ?>


            <div class="staff-bookings-panel">


                <div class="staff-bookings-panel-header">

                    <div>

                        <span>
                            BOOKING OVERVIEW
                        </span>

                        <h2>
                            Customer Journeys
                        </h2>

                    </div>

                    <strong>
                        <?php
                        echo $bookingResult
                            ? $bookingResult->num_rows
                            : 0;
                        ?>
                        Bookings
                    </strong>

                </div>


                <?php if ($bookingResult && $bookingResult->num_rows > 0): ?>


                    <div class="staff-booking-list">


                        <?php while ($booking = $bookingResult->fetch_assoc()): ?>

                            <?php

                            $journey = !empty($booking["package_name"])
                                ? $booking["package_name"]
                                : $booking["accommodation_name"];

                            ?>


                            <article class="staff-booking-row">


                                <div class="staff-booking-number">

                                    <span>
                                        BOOKING
                                    </span>

                                    <strong>
                                        #<?php echo $booking["booking_id"]; ?>
                                    </strong>

                                </div>


                                <div class="staff-booking-customer">

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $booking["full_name"]
                                        );
                                        ?>
                                    </strong>

                                    <span>
                                        <?php
                                        echo htmlspecialchars(
                                            $booking["email"]
                                        );
                                        ?>
                                    </span>

                                </div>


                                <div class="staff-booking-journey">

                                    <span>
                                        JOURNEY
                                    </span>

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $journey
                                        );
                                        ?>
                                    </strong>

                                    <small>
                                        <?php
                                        echo htmlspecialchars(
                                            $booking["destination_name"]
                                        );
                                        ?>
                                    </small>

                                </div>


                                <div class="staff-booking-date">

                                    <span>
                                        TRAVEL DATE
                                    </span>

                                    <strong>

                                        <?php

                                        echo date(
                                            "d M Y",
                                            strtotime(
                                                $booking["travel_date"]
                                            )
                                        );

                                        ?>

                                    </strong>

                                    <small>
                                        <?php
                                        echo $booking[
                                            "number_of_travellers"
                                        ];
                                        ?>
                                        Travellers
                                    </small>

                                </div>


                                <div class="staff-booking-payment">

                                    <span>
                                        PAYMENT
                                    </span>

                                    <strong>
                                        LKR
                                        <?php
                                        echo number_format(
                                            $booking["total_amount"]
                                        );
                                        ?>
                                    </strong>

                                    <small>
                                        <?php
                                        echo htmlspecialchars(
                                            $booking["payment_status"]
                                        );
                                        ?>
                                    </small>

                                </div>


                                <div class="staff-booking-action">

                                    <form method="POST">

                                        <input
                                            type="hidden"
                                            name="booking_id"
                                            value="<?php
                                            echo $booking["booking_id"];
                                            ?>"
                                        >

                                        <select
                                            name="booking_status"
                                        >

                                            <option
                                                value="pending"
                                                <?php
                                                echo $booking[
                                                    "booking_status"
                                                ] === "pending"
                                                    ? "selected"
                                                    : "";
                                                ?>
                                            >
                                                Pending
                                            </option>

                                            <option
                                                value="confirmed"
                                                <?php
                                                echo $booking[
                                                    "booking_status"
                                                ] === "confirmed"
                                                    ? "selected"
                                                    : "";
                                                ?>
                                            >
                                                Confirmed
                                            </option>

                                            <option
                                                value="completed"
                                                <?php
                                                echo $booking[
                                                    "booking_status"
                                                ] === "completed"
                                                    ? "selected"
                                                    : "";
                                                ?>
                                            >
                                                Completed
                                            </option>

                                            <option
                                                value="cancelled"
                                                <?php
                                                echo $booking[
                                                    "booking_status"
                                                ] === "cancelled"
                                                    ? "selected"
                                                    : "";
                                                ?>
                                            >
                                                Cancelled
                                            </option>

                                        </select>

                                        <button type="submit">
                                            Update
                                        </button>

                                    </form>

                                </div>


                            </article>


                        <?php endwhile; ?>


                    </div>


                <?php else: ?>


                    <div class="staff-no-bookings">

                        <h2>
                            No bookings yet
                        </h2>

                        <p>
                            Customer bookings will appear here.
                        </p>

                    </div>


                <?php endif; ?>


            </div>


            <div class="staff-bookings-back">

                <a
                    href="staff-dashboard.php"
                >
                    ← Back to Staff Dashboard
                </a>

            </div>


        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>