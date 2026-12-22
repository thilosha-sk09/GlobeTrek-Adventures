<?php

session_start();


/* =========================================
   ADMIN LOGIN CHECK
   ========================================= */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}

if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {

    header("Location: ../index.php");
    exit;

}


require_once "../config/database.php";

$pageTitle = "Admin Dashboard | GlobeTrek Adventures";


/* =========================================
   DASHBOARD COUNTS
   ========================================= */

$totalUsers = 0;
$totalCustomers = 0;
$totalStaff = 0;
$totalBookings = 0;
$totalQueries = 0;


/* TOTAL USERS */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
");

if ($result) {
    $totalUsers = (int) $result->fetch_assoc()["total"];
}


/* CUSTOMERS */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'customer'
");

if ($result) {
    $totalCustomers = (int) $result->fetch_assoc()["total"];
}


/* STAFF */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'staff'
");

if ($result) {
    $totalStaff = (int) $result->fetch_assoc()["total"];
}


/* BOOKINGS */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM bookings
");

if ($result) {
    $totalBookings = (int) $result->fetch_assoc()["total"];
}


/* QUERIES */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM queries
");

if ($result) {
    $totalQueries = (int) $result->fetch_assoc()["total"];
}


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="admin-dashboard-page">

        <div class="container">


            <!-- HEADER -->

            <div class="admin-dashboard-header">

                <p class="section-tagline">
                    ADMIN PORTAL
                </p>

                <h1>
                    Admin Dashboard
                </h1>

                <p>
                    Monitor GlobeTrek users, bookings and customer activity.
                </p>

            </div>


            <!-- STATISTICS -->

            <div class="admin-stats">


                <div class="admin-stat-card">

                    <span>
                        Total Users
                    </span>

                    <strong>
                        <?php echo $totalUsers; ?>
                    </strong>

                </div>


                <div class="admin-stat-card">

                    <span>
                        Customers
                    </span>

                    <strong>
                        <?php echo $totalCustomers; ?>
                    </strong>

                </div>


                <div class="admin-stat-card">

                    <span>
                        Staff
                    </span>

                    <strong>
                        <?php echo $totalStaff; ?>
                    </strong>

                </div>


                <div class="admin-stat-card">

                    <span>
                        Bookings
                    </span>

                    <strong>
                        <?php echo $totalBookings; ?>
                    </strong>

                </div>


                <div class="admin-stat-card">

                    <span>
                        Customer Queries
                    </span>

                    <strong>
                        <?php echo $totalQueries; ?>
                    </strong>

                </div>


            </div>


            <!-- MANAGEMENT -->

            <div class="admin-management">

                <div class="admin-management-header">

                    <p class="section-tagline">
                        MANAGEMENT
                    </p>

                    <h2>
                        Manage GlobeTrek
                    </h2>

                </div>


                <div class="admin-management-grid">


                    <!-- USER MANAGEMENT -->

                    <div class="admin-management-card">

                        <h3>
                            User Management
                        </h3>

                        <p>
                            View customers and staff accounts
                            and manage their roles.
                        </p>

                        <a href="admin-users.php">
                            Manage Users →
                        </a>

                    </div>


                    <!-- BOOKING MANAGEMENT -->

                    <div class="admin-management-card">

                        <h3>
                            Booking Management
                        </h3>

                        <p>
                            Monitor customer bookings and
                            booking statuses.
                        </p>

                        <a href="admin-bookings.php">
                        View Bookings →
                      </a>

                    </div>


                    <!-- CUSTOMER QUERIES -->

                    <div class="admin-management-card">

                        <h3>
                            Customer Queries
                        </h3>

                        <p>
                            Monitor customer enquiries submitted
                            through the website.
                        </p>

                        <a href="admin-queries.php">
                             View Queries →
                       </a>

                    </div>


                    <!-- REPORTS & SECURITY -->

                    <div class="admin-management-card">

                        <h3>
                            Reports & Security
                        </h3>

                        <p>
                            View system reports, booking statistics
                            and security information.
                        </p>

                        <a href="admin-reports.php">
                            View Reports →
                        </a>

                    </div>


                </div>

            </div>


        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>