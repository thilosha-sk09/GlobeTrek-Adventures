<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "staff") {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$pageTitle = "Manage Services | GlobeTrek Adventures";

$message = "";
$error = "";


/* =========================================
   UPDATE ACCOMMODATION
   ========================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["service_type"]) &&
    $_POST["service_type"] === "accommodation"
) {

    $id = (int) ($_POST["service_id"] ?? 0);
    $price = (float) ($_POST["price"] ?? 0);
    $rating = (float) ($_POST["rating"] ?? 0);
    $status = $_POST["status"] ?? "available";

    $allowedStatus = ["available", "unavailable"];

    if (
        $id > 0 &&
        $price > 0 &&
        $rating >= 0 &&
        $rating <= 5 &&
        in_array($status, $allowedStatus)
    ) {

        $stmt = $conn->prepare("
            UPDATE accommodations
            SET price_per_night = ?,
                rating = ?,
                status = ?
            WHERE accommodation_id = ?
        ");

        if ($stmt) {

            $stmt->bind_param(
                "ddsi",
                $price,
                $rating,
                $status,
                $id
            );

            if ($stmt->execute()) {
                $message = "Accommodation updated successfully.";
            } else {
                $error = "Unable to update accommodation.";
            }

            $stmt->close();

        } else {
            $error = "Database error occurred.";
        }
    }
}


/* =========================================
   UPDATE TRANSPORT
   ========================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["service_type"]) &&
    $_POST["service_type"] === "transport"
) {

    $id = (int) ($_POST["service_id"] ?? 0);
    $price = (float) ($_POST["price"] ?? 0);
    $capacity = (int) ($_POST["capacity"] ?? 0);
    $status = $_POST["status"] ?? "available";

    $allowedStatus = ["available", "unavailable"];

    if (
        $id > 0 &&
        $price > 0 &&
        $capacity > 0 &&
        in_array($status, $allowedStatus)
    ) {

        $stmt = $conn->prepare("
            UPDATE transport_services
            SET price_per_day = ?,
                capacity = ?,
                status = ?
            WHERE transport_id = ?
        ");

        if ($stmt) {

            $stmt->bind_param(
                "disi",
                $price,
                $capacity,
                $status,
                $id
            );

            if ($stmt->execute()) {
                $message = "Transport service updated successfully.";
            } else {
                $error = "Unable to update transport service.";
            }

            $stmt->close();

        } else {
            $error = "Database error occurred.";
        }
    }
}


/* =========================================
   GET ACCOMMODATIONS
   ========================================= */

$accommodationQuery = "
    SELECT
        a.accommodation_id,
        a.name,
        a.accommodation_type,
        a.price_per_night,
        a.rating,
        a.status,
        d.name AS destination_name
    FROM accommodations a
    LEFT JOIN destinations d
        ON a.destination_id = d.destination_id
    ORDER BY a.accommodation_id ASC
";

$accommodationResult = $conn->query($accommodationQuery);


/* =========================================
   GET TRANSPORT
   ========================================= */

$transportQuery = "
    SELECT
        transport_id,
        service_name,
        transport_type,
        price_per_day,
        capacity,
        status
    FROM transport_services
    ORDER BY transport_id ASC
";

$transportResult = $conn->query($transportQuery);


require_once "../includes/header.php";
require_once "../includes/navbar.php";
?>

<main>

    <!-- HERO -->

    <section class="staff-services-hero">

        <div class="staff-services-hero-content">

            <p>STAFF PORTAL</p>

            <h1>Accommodation & Transport</h1>

            <span>
                Coordinate the services available for customer journeys.
            </span>

        </div>

    </section>


    <section class="staff-services-section">

        <div class="container">

            <?php if ($message): ?>

                <div class="service-alert success">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>


            <?php if ($error): ?>

                <div class="service-alert error">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>


            <!-- ACCOMMODATION -->

            <div class="service-block">

                <div class="service-heading">

                    <div>
                        <p class="section-tagline">ACCOMMODATION</p>

                        <h2>Manage Stays</h2>

                        <p>
                            Update accommodation pricing, ratings and availability.
                        </p>
                    </div>

                </div>


                <div class="service-table-wrapper">

                    <?php if ($accommodationResult && $accommodationResult->num_rows > 0): ?>

                        <table class="service-table">

                            <thead>

                                <tr>
                                    <th>Accommodation</th>
                                    <th>Location</th>
                                    <th>Type</th>
                                    <th>Price / Night</th>
                                    <th>Rating</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php while ($accommodation = $accommodationResult->fetch_assoc()): ?>

                                    <tr>

                                        <td>
                                            <strong>
                                                <?php echo htmlspecialchars($accommodation["name"]); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($accommodation["destination_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($accommodation["accommodation_type"]); ?>
                                        </td>

                                        <td>

                                            <form method="POST" class="service-inline-form">

                                                <input type="hidden" name="service_type" value="accommodation">

                                                <input
                                                    type="hidden"
                                                    name="service_id"
                                                    value="<?php echo $accommodation["accommodation_id"]; ?>"
                                                >

                                                <input
                                                    type="number"
                                                    name="price"
                                                    value="<?php echo $accommodation["price_per_night"]; ?>"
                                                    min="1"
                                                    required
                                                >

                                        </td>

                                        <td>

                                                <input
                                                    type="number"
                                                    name="rating"
                                                    value="<?php echo $accommodation["rating"]; ?>"
                                                    min="0"
                                                    max="5"
                                                    step="0.1"
                                                    required
                                                >

                                        </td>

                                        <td>

                                                <select name="status">

                                                    <option
                                                        value="available"
                                                        <?php echo $accommodation["status"] === "available" ? "selected" : ""; ?>
                                                    >
                                                        Available
                                                    </option>

                                                    <option
                                                        value="unavailable"
                                                        <?php echo $accommodation["status"] === "unavailable" ? "selected" : ""; ?>
                                                    >
                                                        Unavailable
                                                    </option>

                                                </select>

                                        </td>

                                        <td>

                                                <button
                                                    type="submit"
                                                    class="service-save-btn"
                                                >
                                                    Save
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    <?php else: ?>

                        <div class="service-empty">
                            No accommodation services available.
                        </div>

                    <?php endif; ?>

                </div>

            </div>


            <!-- TRANSPORT -->

            <div class="service-block transport-block">

                <div class="service-heading">

                    <div>
                        <p class="section-tagline">TRANSPORT</p>

                        <h2>Manage Transport</h2>

                        <p>
                            Update transport pricing, capacity and availability.
                        </p>
                    </div>

                </div>


                <div class="service-table-wrapper">

                    <?php if ($transportResult && $transportResult->num_rows > 0): ?>

                        <table class="service-table">

                            <thead>

                                <tr>
                                    <th>Service</th>
                                    <th>Type</th>
                                    <th>Price / Day</th>
                                    <th>Capacity</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php while ($transport = $transportResult->fetch_assoc()): ?>

                                    <tr>

                                        <td>
                                            <strong>
                                                <?php echo htmlspecialchars($transport["service_name"]); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($transport["transport_type"]); ?>
                                        </td>

                                        <td>

                                            <form method="POST" class="service-inline-form">

                                                <input type="hidden" name="service_type" value="transport">

                                                <input
                                                    type="hidden"
                                                    name="service_id"
                                                    value="<?php echo $transport["transport_id"]; ?>"
                                                >

                                                <input
                                                    type="number"
                                                    name="price"
                                                    value="<?php echo $transport["price_per_day"]; ?>"
                                                    min="1"
                                                    required
                                                >

                                        </td>

                                        <td>

                                                <input
                                                    type="number"
                                                    name="capacity"
                                                    value="<?php echo $transport["capacity"]; ?>"
                                                    min="1"
                                                    required
                                                >

                                        </td>

                                        <td>

                                                <select name="status">

                                                    <option
                                                        value="available"
                                                        <?php echo $transport["status"] === "available" ? "selected" : ""; ?>
                                                    >
                                                        Available
                                                    </option>

                                                    <option
                                                        value="unavailable"
                                                        <?php echo $transport["status"] === "unavailable" ? "selected" : ""; ?>
                                                    >
                                                        Unavailable
                                                    </option>

                                                </select>

                                        </td>

                                        <td>

                                                <button
                                                    type="submit"
                                                    class="service-save-btn"
                                                >
                                                    Save
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    <?php else: ?>

                        <div class="service-empty">
                            No transport services available.
                        </div>

                    <?php endif; ?>

                </div>

            </div>


            <div class="service-back">

                <a href="staff-dashboard.php">
                    ← Back to Staff Dashboard
                </a>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>