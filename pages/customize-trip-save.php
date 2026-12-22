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


/* =========================================
   GET FORM DATA
   ========================================= */

$userId = (int) $_SESSION["user_id"];

$destinationId = isset($_POST["destination_id"])
    ? (int) $_POST["destination_id"]
    : 0;

$accommodationId = !empty($_POST["accommodation_id"])
    ? (int) $_POST["accommodation_id"]
    : null;

$transportId = !empty($_POST["transport_id"])
    ? (int) $_POST["transport_id"]
    : null;

$durationDays = isset($_POST["duration_days"])
    ? (int) $_POST["duration_days"]
    : 0;

$activities = isset($_POST["activities"])
    ? $_POST["activities"]
    : [];


/* =========================================
   VALIDATION
   ========================================= */

if ($destinationId <= 0 || $durationDays <= 0) {

    header("Location: customize-trip.php");
    exit;

}


/* =========================================
   ACTIVITIES
   ========================================= */

$activityPrices = [
    "Cultural Experiences" => 5000,
    "Beach Activities" => 4000,
    "Wildlife Safari" => 10000,
    "Adventure Activities" => 7000,
    "Food Experiences" => 3000,
    "Scenic Tours" => 5000
];


$totalAmount = 0;

$selectedActivities = [];


foreach ($activities as $activity) {

    if (isset($activityPrices[$activity])) {

        $totalAmount += $activityPrices[$activity];

        $selectedActivities[] = $activity;

    }

}


/* =========================================
   ACCOMMODATION COST
   ========================================= */

if ($accommodationId !== null) {

    $accommodationQuery = "
        SELECT price_per_night
        FROM accommodations
        WHERE accommodation_id = ?
          AND status = 'available'
        LIMIT 1
    ";

    $stmt = $conn->prepare($accommodationQuery);

    $stmt->bind_param("i", $accommodationId);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($accommodation = $result->fetch_assoc()) {

        $totalAmount +=
            (float) $accommodation["price_per_night"]
            * $durationDays;

    }

    $stmt->close();

}


/* =========================================
   TRANSPORT COST
   ========================================= */

if ($transportId !== null) {

    $transportQuery = "
        SELECT price_per_day
        FROM transport_services
        WHERE transport_id = ?
          AND status = 'available'
        LIMIT 1
    ";

    $stmt = $conn->prepare($transportQuery);

    $stmt->bind_param("i", $transportId);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($transport = $result->fetch_assoc()) {

        $totalAmount +=
            (float) $transport["price_per_day"]
            * $durationDays;

    }

    $stmt->close();

}


/* =========================================
   ACTIVITIES TEXT
   ========================================= */

$activitiesText = !empty($selectedActivities)
    ? implode(", ", $selectedActivities)
    : null;


/* =========================================
   SAVE CUSTOMIZED TRIP
   ========================================= */

$insertQuery = "
    INSERT INTO customized_trips
    (
        user_id,
        destination_id,
        accommodation_id,
        transport_id,
        duration_days,
        activities,
        total_amount,
        trip_status
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, 'submitted')
";


$stmt = $conn->prepare($insertQuery);

$stmt->bind_param(
    "iiiisds",
    $userId,
    $destinationId,
    $accommodationId,
    $transportId,
    $durationDays,
    $activitiesText,
    $totalAmount
);


if ($stmt->execute()) {

    $customTripId = $stmt->insert_id;

    $stmt->close();

    header(
        "Location: customize-trip-success.php?id="
        . $customTripId
    );

    exit;

}


/* =========================================
   ERROR
   ========================================= */

$stmt->close();

echo "Unable to save your customized trip. Please try again.";

?>