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

$pageTitle = "Staff Dashboard | GlobeTrek Adventures";


/* =========================================
   DASHBOARD COUNTS
   ========================================= */

$totalBookings = 0;
$pendingBookings = 0;
$totalQueries = 0;


/* TOTAL BOOKINGS */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM bookings
");

if ($result) {

    $row = $result->fetch_assoc();

    $totalBookings = (int) $row["total"];

}


/* PENDING BOOKINGS */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE booking_status = 'pending'
");

if ($result) {

    $row = $result->fetch_assoc();

    $pendingBookings = (int) $row["total"];

}


/* OPEN QUERIES */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM queries
    WHERE status IN ('open', 'in_progress')
");

if ($result) {

    $row = $result->fetch_assoc();

    $totalQueries = (int) $row["total"];

}


/* =========================================
   RECENT BOOKINGS
   ========================================= */

$recentBookingsQuery = "
    SELECT
        b.booking_id,
        b.travel_date,
        b.number_of_travellers,
        b.total_amount,
        b.booking_status,
        u.full_name,

        tp.package_name,
        a.name AS accommodation_name

    FROM bookings b

    INNER JOIN users u
        ON b.user_id = u.user_id

    LEFT JOIN tour_packages tp
        ON b.package_id = tp.package_id

    LEFT JOIN accommodations a
        ON b.accommodation_id = a.accommodation_id

    ORDER BY b.booked_at DESC

    LIMIT 8
";

$recentBookings = $conn->query($recentBookingsQuery);


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="staff-dashboard-page">

        <div class="container">


            <!-- PAGE HEADER -->

            <div class="staff-dashboard-header">

                <p class="section-tagline">
                    STAFF PORTAL
                </p>

                <h1>
                    Staff Dashboard
                </h1>

                <p>
                    Manage customer bookings and enquiries from one place.
                </p>

            </div>


            <!-- STAT CARDS -->

            <div class="staff-stats">


                <div class="staff-stat-card">

                    <span>
                        Total Bookings
                    </span>

                    <strong>
                        <?php echo $totalBookings; ?>
                    </strong>

                </div>


                <div class="staff-stat-card">

                    <span>
                        Pending Bookings
                    </span>

                    <strong>
                        <?php echo $pendingBookings; ?>
                    </strong>

                </div>


                <div class="staff-stat-card">

                    <span>
                        Open Queries
                    </span>

                    <strong>
                        <?php echo $totalQueries; ?>
                    </strong>

                </div>


            </div>


            <!-- RECENT BOOKINGS -->

            <div class="staff-bookings-card">

                <div class="staff-section-heading">

                    <div>

                        <p class="section-tagline">
                            RECENT ACTIVITY
                        </p>

                        <h2>
                            Recent Bookings
                        </h2>

                    </div>

                </div>


                <?php if ($recentBookings && $recentBookings->num_rows > 0): ?>

                    <div class="staff-booking-table">

                        <table>

                            <thead>

                                <tr>

                                    <th>
                                        Booking
                                    </th>

                                    <th>
                                        Customer
                                    </th>

                                    <th>
                                        Journey
                                    </th>

                                    <th>
                                        Travel Date
                                    </th>

                                    <th>
                                        Amount
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php while ($booking = $recentBookings->fetch_assoc()): ?>

                                    <?php

                                    $journey = !empty($booking["package_name"])
                                        ? $booking["package_name"]
                                        : $booking["accommodation_name"];

                                    ?>

                                    <tr>

                                        <td>
                                            #<?php echo $booking["booking_id"]; ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($booking["full_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($journey); ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo date(
                                                "d M Y",
                                                strtotime($booking["travel_date"])
                                            );
                                            ?>
                                        </td>

                                        <td>
                                            LKR
                                            <?php
                                            echo number_format(
                                                $booking["total_amount"]
                                            );
                                            ?>
                                        </td>

                                        <td>

                                            <span class="staff-status">

                                                <?php
                                                echo htmlspecialchars(
                                                    $booking["booking_status"]
                                                );
                                                ?>

                                            </span>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <div class="staff-empty">

                        No bookings available yet.

                    </div>

                <?php endif; ?>


            </div>


            <!-- STAFF ACTIONS -->

         <div class="staff-actions">

         <a
    href="staff-services.php"
    class="staff-action-card"
>

    <strong>
        Accommodation & Transport
    </strong>

    <span>
        Coordinate travel services → 
    </span>

</a>

    <!-- VIEW TOUR PACKAGES -->

    <a
        href="tour-packages.php"
        class="staff-action-card"
    >

        <strong>
            Tour Packages
        </strong>

        <span>
            View available packages →
        </span>

    </a>


    <!-- MANAGE TOUR PACKAGES -->

    <a
        href="staff-packages.php"
        class="staff-action-card"
    >

        <strong>
            Manage Tour Packages
        </strong>

        <span>
            Update package details and availability →
        </span>

    </a>


    <!-- MANAGE BOOKINGS -->

    <a
        href="staff-bookings.php"
        class="staff-action-card"
    >

        <strong>
            Manage Bookings
        </strong>

        <span>
            View and update booking information →
        </span>

    </a>


    <!-- CUSTOMER QUERIES -->

    <a
        href="staff-queries.php"
        class="staff-action-card"
    >

        <strong>
            Customer Queries
        </strong>

        <span>
            View and respond to enquiries →
        </span>

    </a>

</div>


        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>