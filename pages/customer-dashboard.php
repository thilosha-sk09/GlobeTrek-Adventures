<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "customer"
) {
    header("Location: ../index.php");
    exit;
}

require_once "../config/database.php";

$pageTitle = "Customer Dashboard | GlobeTrek Adventures";

$userId = (int) $_SESSION["user_id"];

$totalBookings = 0;
$pendingBookings = 0;
$totalQueries = 0;
$totalCustomTrips = 0;


//TOTAL BOOKINGS//

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE user_id = ?
");

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $totalBookings = (int) $row["total"];
}

$stmt->close();


//PENDING BOOKINGS//

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE user_id = ?
      AND booking_status = 'pending'
");

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $pendingBookings = (int) $row["total"];
}

$stmt->close();


//CUSTOMER QUERIES//

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM queries
    WHERE user_id = ?
");

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $totalQueries = (int) $row["total"];
}

$stmt->close();


//CUSTOM TRIPS//

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM customized_trips
    WHERE user_id = ?
");

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $totalCustomTrips = (int) $row["total"];
}

$stmt->close();


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="customer-dashboard-page">

        <div class="container">


            <!-- HEADER -->

            <div class="customer-dashboard-header">

                <p class="section-tagline">
                    WELCOME BACK
                </p>

                <h1>
                    Hello,
                    <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
                </h1>

                <p>
                    Manage your journeys, bookings and personalised trips
                    from one place.
                </p>

            </div>


            <!-- STATS -->

            <div class="customer-stats">

                <div class="customer-stat-card">

                    <span>
                        My Bookings
                    </span>

                    <strong>
                        <?php echo $totalBookings; ?>
                    </strong>

                </div>


                <div class="customer-stat-card">

                    <span>
                        Pending Bookings
                    </span>

                    <strong>
                        <?php echo $pendingBookings; ?>
                    </strong>

                </div>


                <div class="customer-stat-card">

                    <span>
                        Custom Trips
                    </span>

                    <strong>
                        <?php echo $totalCustomTrips; ?>
                    </strong>

                </div>


                <div class="customer-stat-card">

                    <span>
                        My Queries
                    </span>

                    <strong>
                        <?php echo $totalQueries; ?>
                    </strong>

                </div>

            </div>


            <!-- QUICK ACTIONS -->

            <div class="customer-dashboard-section">

                <p class="section-tagline">
                    QUICK ACCESS
                </p>

                <h2>
                    Plan Your Next Journey
                </h2>


                <div class="customer-action-grid">


                    <a
                        href="tour-packages.php"
                        class="customer-action-card"
                    >

                        <span class="customer-action-icon">
                            ✦
                        </span>

                        <h3>
                            Explore Tour Packages
                        </h3>

                        <p>
                            Browse our available Sri Lankan
                            travel packages.
                        </p>

                        <strong>
                            Explore →
                        </strong>

                    </a>


                    <a
                        href="customize-trip.php"
                        class="customer-action-card"
                    >

                        <span class="customer-action-icon">
                            ✧
                        </span>

                        <h3>
                            Customize Your Trip
                        </h3>

                        <p>
                            Build a journey around your own
                            preferences and interests.
                        </p>

                        <strong>
                            Plan Trip →
                        </strong>

                    </a>


                    <a
                        href="my-bookings.php"
                        class="customer-action-card"
                    >

                        <span class="customer-action-icon">
                            ✓
                        </span>

                        <h3>
                            My Bookings
                        </h3>

                        <p>
                            View your bookings and payment
                            information.
                        </p>

                        <strong>
                            View Bookings →
                        </strong>

                    </a>


                    <a
                        href="contact.php"
                        class="customer-action-card"
                    >

                        <span class="customer-action-icon">
                            ?
                        </span>

                        <h3>
                            Contact GlobeTrek
                        </h3>

                        <p>
                            Send us a question or request
                            assistance with your journey.
                        </p>

                        <strong>
                            Contact Us →
                        </strong>

                    </a>


                </div>

            </div>


        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>