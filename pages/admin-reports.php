<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$pageTitle = "Admin Reports | GlobeTrek Adventures";


/* =========================================
   REPORT COUNTS
   ========================================= */

$totalUsers = 0;
$totalCustomers = 0;
$totalStaff = 0;
$totalBookings = 0;
$totalRevenue = 0;
$pendingBookings = 0;
$confirmedBookings = 0;
$completedBookings = 0;


/* USERS */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
");

if ($result) {
    $row = $result->fetch_assoc();
    $totalUsers = (int) $row["total"];
}


/* CUSTOMERS */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'customer'
");

if ($result) {
    $row = $result->fetch_assoc();
    $totalCustomers = (int) $row["total"];
}


/* STAFF */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'staff'
");

if ($result) {
    $row = $result->fetch_assoc();
    $totalStaff = (int) $row["total"];
}


/* BOOKINGS */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM bookings
");

if ($result) {
    $row = $result->fetch_assoc();
    $totalBookings = (int) $row["total"];
}


/* REVENUE */

$result = $conn->query("
    SELECT COALESCE(SUM(total_amount), 0) AS total
    FROM bookings
    WHERE payment_status = 'paid'
");

if ($result) {
    $row = $result->fetch_assoc();
    $totalRevenue = (float) $row["total"];
}


/* PENDING */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE booking_status = 'pending'
");

if ($result) {
    $row = $result->fetch_assoc();
    $pendingBookings = (int) $row["total"];
}


/* CONFIRMED */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE booking_status = 'confirmed'
");

if ($result) {
    $row = $result->fetch_assoc();
    $confirmedBookings = (int) $row["total"];
}


/* COMPLETED */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE booking_status = 'completed'
");

if ($result) {
    $row = $result->fetch_assoc();
    $completedBookings = (int) $row["total"];
}


/* =========================================
   PACKAGE BOOKING REPORT
   ========================================= */

$packageReport = $conn->query("
    SELECT
        tp.package_name,
        COUNT(b.booking_id) AS booking_count
    FROM tour_packages tp
    LEFT JOIN bookings b
        ON tp.package_id = b.package_id
    GROUP BY tp.package_id, tp.package_name
    ORDER BY booking_count DESC
    LIMIT 8
");


require_once "../includes/header.php";
require_once "../includes/navbar.php";
?>

<main>

    <!-- ADMIN REPORT HERO -->

    <section class="admin-report-hero">

        <div class="admin-report-hero-content">

            <p>ADMINISTRATION</p>

            <h1>Reports & Overview</h1>

            <span>
                Monitor users, bookings and business activity across GlobeTrek Adventures.
            </span>

        </div>

    </section>


    <section class="admin-report-section">

        <div class="container">


            <!-- SUMMARY -->

            <div class="report-heading">

                <div>

                    <p class="section-tagline">
                        BUSINESS SUMMARY
                    </p>

                    <h2>
                        Current Overview
                    </h2>

                </div>

                <a href="admin-dashboard.php" class="report-back">
                    ← Admin Dashboard
                </a>

            </div>


            <!-- STAT GRID -->

            <div class="report-stat-grid">

                <div class="report-stat">

                    <span>Total Users</span>

                    <strong>
                        <?php echo $totalUsers; ?>
                    </strong>

                </div>


                <div class="report-stat">

                    <span>Customers</span>

                    <strong>
                        <?php echo $totalCustomers; ?>
                    </strong>

                </div>


                <div class="report-stat">

                    <span>Staff Members</span>

                    <strong>
                        <?php echo $totalStaff; ?>
                    </strong>

                </div>


                <div class="report-stat">

                    <span>Total Bookings</span>

                    <strong>
                        <?php echo $totalBookings; ?>
                    </strong>

                </div>


                <div class="report-stat">

                    <span>Paid Revenue</span>

                    <strong>
                        LKR <?php echo number_format($totalRevenue); ?>
                    </strong>

                </div>

            </div>


            <!-- BOOKING STATUS -->

            <div class="report-panel">

                <div class="report-panel-heading">

                    <div>

                        <p class="section-tagline">
                            BOOKING STATUS
                        </p>

                        <h2>
                            Booking Overview
                        </h2>

                    </div>

                </div>


                <div class="booking-status-grid">

                    <div>
                        <span>Pending</span>
                        <strong><?php echo $pendingBookings; ?></strong>
                    </div>

                    <div>
                        <span>Confirmed</span>
                        <strong><?php echo $confirmedBookings; ?></strong>
                    </div>

                    <div>
                        <span>Completed</span>
                        <strong><?php echo $completedBookings; ?></strong>
                    </div>

                </div>

            </div>


            <!-- PACKAGE REPORT -->

            <div class="report-panel">

                <div class="report-panel-heading">

                    <div>

                        <p class="section-tagline">
                            PACKAGE ACTIVITY
                        </p>

                        <h2>
                            Package Booking Report
                        </h2>

                    </div>

                </div>


                <?php if ($packageReport && $packageReport->num_rows > 0): ?>

                    <div class="package-report-list">

                        <?php while ($package = $packageReport->fetch_assoc()): ?>

                            <div class="package-report-row">

                                <span>
                                    <?php echo htmlspecialchars($package["package_name"]); ?>
                                </span>

                                <strong>
                                    <?php echo (int) $package["booking_count"]; ?>
                                    bookings
                                </strong>

                            </div>

                        <?php endwhile; ?>

                    </div>

                <?php else: ?>

                    <p class="report-empty">
                        No package booking data available yet.
                    </p>

                <?php endif; ?>

            </div>


            <!-- SECURITY INFORMATION -->

            <div class="security-panel">

                <div class="security-icon">
                    ✓
                </div>

                <div>

                    <p class="section-tagline">
                        SECURITY
                    </p>

                    <h2>
                        System Access Controls
                    </h2>

                    <p>
                        GlobeTrek uses role-based access to separate
                        customer, staff and administrator functions.
                        User passwords are stored using secure password hashing.
                    </p>

                    <div class="security-points">

                        <span>✓ Role-based access</span>

                        <span>✓ Password hashing</span>

                        <span>✓ Protected staff pages</span>

                        <span>✓ Protected admin pages</span>

                    </div>

                </div>

            </div>


        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>