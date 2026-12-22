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

$pageTitle = "Customize Your Trip | GlobeTrek Adventures";


/* =========================================
   GET SELECTED TRANSPORT
   ========================================= */

$selectedTransportId = isset($_GET["transport_id"])
    ? (int) $_GET["transport_id"]
    : 0;

$selectedTransport = null;


if ($selectedTransportId > 0) {

    $transportQuery = "
        SELECT
            transport_id,
            service_name,
            transport_type,
            price_per_day
        FROM transport_services
        WHERE transport_id = ?
          AND status = 'available'
        LIMIT 1
    ";

    $stmt = $conn->prepare($transportQuery);

    $stmt->bind_param("i", $selectedTransportId);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $selectedTransport = $result->fetch_assoc();
    }

    $stmt->close();
}


/* =========================================
   GET DESTINATIONS
   ========================================= */

$destinationResult = $conn->query("
    SELECT destination_id, name
    FROM destinations
    ORDER BY name ASC
");


/* =========================================
   GET ACCOMMODATIONS
   ========================================= */

$accommodationResult = $conn->query("
    SELECT
        accommodation_id,
        name,
        destination_id,
        price_per_night
    FROM accommodations
    WHERE status = 'available'
    ORDER BY name ASC
");


/* =========================================
   GET TRANSPORT SERVICES
   ========================================= */

$transportResult = $conn->query("
    SELECT
        transport_id,
        service_name,
        transport_type,
        price_per_day
    FROM transport_services
    WHERE status = 'available'
    ORDER BY service_name ASC
");


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="customize-trip-page">

        <div class="container">

            <div class="customize-header">

                <p class="section-tagline">
                    PLAN YOUR JOURNEY
                </p>

                <h1>
                    Create Your Perfect Sri Lankan Trip
                </h1>

                <p>
                    Choose your destinations, stay, transport and
                    experiences to build a journey around your preferences.
                </p>

            </div>


            <form
                method="POST"
                action="customize-trip-save.php"
                class="customize-trip-form"
            >


                <!-- DESTINATION -->

                <div class="customize-form-group">

                    <label for="destination_id">
                        Destination
                    </label>

                    <select
                        name="destination_id"
                        id="destination_id"
                        required
                    >

                        <option value="">
                            Select a destination
                        </option>

                        <?php while ($destination = $destinationResult->fetch_assoc()): ?>

                            <option
                                value="<?php echo $destination["destination_id"]; ?>"
                            >

                                <?php echo htmlspecialchars($destination["name"]); ?>

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>


                <!-- ACCOMMODATION -->

                <div class="customize-form-group">

                    <label for="accommodation_id">
                        Accommodation
                    </label>

                    <select
                        name="accommodation_id"
                        id="accommodation_id"
                    >

                        <option value="">
                            Select accommodation
                        </option>

                        <?php while ($accommodation = $accommodationResult->fetch_assoc()): ?>

                            <option
                                value="<?php echo $accommodation["accommodation_id"]; ?>"
                            >

                                <?php echo htmlspecialchars($accommodation["name"]); ?>

                                -
                                LKR
                                <?php echo number_format($accommodation["price_per_night"]); ?>
                                / Night

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>


                <!-- TRANSPORT -->

                <div class="customize-form-group">

                    <label for="transport_id">
                        Transport
                    </label>

                    <select
                        name="transport_id"
                        id="transport_id"
                    >

                        <option value="">
                            Select transport
                        </option>

                        <?php while ($transport = $transportResult->fetch_assoc()): ?>

                            <option
                                value="<?php echo $transport["transport_id"]; ?>"
                                <?php
                                if (
                                    $selectedTransport &&
                                    $selectedTransport["transport_id"]
                                    == $transport["transport_id"]
                                ) {
                                    echo "selected";
                                }
                                ?>
                            >

                                <?php echo htmlspecialchars($transport["service_name"]); ?>

                                -
                                LKR
                                <?php echo number_format($transport["price_per_day"]); ?>
                                / Day

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>


                <!-- DURATION -->

                <div class="customize-form-group">

                    <label for="duration_days">
                        Duration
                    </label>

                    <select
                        name="duration_days"
                        id="duration_days"
                        required
                    >

                        <option value="">
                            Select duration
                        </option>

                        <option value="2">
                            2 Days
                        </option>

                        <option value="3">
                            3 Days
                        </option>

                        <option value="4">
                            4 Days
                        </option>

                        <option value="5">
                            5 Days
                        </option>

                        <option value="7">
                            7 Days
                        </option>

                    </select>

                </div>


                <!-- ACTIVITIES -->

                <div class="customize-form-group">

                    <label>
                        Activities & Experiences
                    </label>

                    <div class="activity-options">

                        <label>
                            <input
                                type="checkbox"
                                name="activities[]"
                                value="Cultural Experiences"
                            >
                            Cultural Experiences
                        </label>

                        <label>
                            <input
                                type="checkbox"
                                name="activities[]"
                                value="Beach Activities"
                            >
                            Beach Activities
                        </label>

                        <label>
                            <input
                                type="checkbox"
                                name="activities[]"
                                value="Wildlife Safari"
                            >
                            Wildlife Safari
                        </label>

                        <label>
                            <input
                                type="checkbox"
                                name="activities[]"
                                value="Adventure Activities"
                            >
                            Adventure Activities
                        </label>

                        <label>
                            <input
                                type="checkbox"
                                name="activities[]"
                                value="Food Experiences"
                            >
                            Food Experiences
                        </label>

                        <label>
                            <input
                                type="checkbox"
                                name="activities[]"
                                value="Scenic Tours"
                            >
                            Scenic Tours
                        </label>

                    </div>

                </div>


                <!-- SUBMIT -->

                <div class="customize-submit">

                    <button
                        type="submit"
                        class="gt-btn gt-btn-primary"
                    >
                        Create My Trip →
                    </button>

                </div>


            </form>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>