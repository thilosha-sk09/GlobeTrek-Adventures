<?php

session_start();


/* =========================================
   LOGIN CHECK
   ========================================= */

if (!isset($_SESSION["user_id"])) {

    $redirect = $_SERVER["REQUEST_URI"];

    header("Location: login.php?redirect=" . urlencode($redirect));
    exit;

}


require_once "../config/database.php";

$pageTitle = "Plan Your Trip | GlobeTrek Adventures";


/* =========================================
   GET SELECTED PACKAGE / ACCOMMODATION /
   TRANSPORT
   ========================================= */

$package = null;
$accommodation = null;
$transport = null;


$packageId = isset($_GET["package_id"])
    ? (int) $_GET["package_id"]
    : 0;


$accommodationId = isset($_GET["accommodation_id"])
    ? (int) $_GET["accommodation_id"]
    : 0;


$transportId = isset($_GET["transport_id"])
    ? (int) $_GET["transport_id"]
    : 0;


/* =========================================
   GET TOUR PACKAGE
   ========================================= */

if ($packageId > 0) {

    $query = "
        SELECT
            tp.package_id,
            tp.package_name,
            tp.package_type,
            tp.duration_days,
            tp.price,
            tp.image,
            tp.max_travellers,
            d.name AS destination_name
        FROM tour_packages tp
        LEFT JOIN destinations d
            ON tp.destination_id = d.destination_id
        WHERE tp.package_id = ?
          AND tp.status = 'active'
        LIMIT 1
    ";

    $stmt = $conn->prepare($query);

    $stmt->bind_param("i", $packageId);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $package = $result->fetch_assoc();

    }

    $stmt->close();
}


//GET ACCOMMODATION//

if ($accommodationId > 0) {

    $query = "
        SELECT
            a.accommodation_id,
            a.name,
            a.accommodation_type,
            a.price_per_night,
            a.image,
            a.rating,
            d.name AS destination_name
        FROM accommodations a
        LEFT JOIN destinations d
            ON a.destination_id = d.destination_id
        WHERE a.accommodation_id = ?
          AND a.status = 'available'
        LIMIT 1
    ";

    $stmt = $conn->prepare($query);

    $stmt->bind_param("i", $accommodationId);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $accommodation = $result->fetch_assoc();

    }

    $stmt->close();
}


/* =========================================
   GET TRANSPORT
   ========================================= */

if ($transportId > 0) {

    $query = "
        SELECT
            transport_id,
            service_name,
            transport_type,
            description,
            price_per_day,
            capacity,
            features,
            image
        FROM transport_services
        WHERE transport_id = ?
          AND status = 'available'
        LIMIT 1
    ";

    $stmt = $conn->prepare($query);

    $stmt->bind_param("i", $transportId);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $transport = $result->fetch_assoc();

    }

    $stmt->close();
}


/* =========================================
   NOTHING SELECTED
   ========================================= */

if (!$package && !$accommodation && !$transport) {

    header("Location: tour-packages.php");
    exit;
}


/* =========================================
   HANDLE BOOKING
   ========================================= */

$successMessage = "";
$errorMessage = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userId = (int) $_SESSION["user_id"];

    $travelDate = $_POST["travel_date"] ?? "";

    $numberOfTravellers = isset($_POST["travellers"])
        ? (int) $_POST["travellers"]
        : 0;

    $specialRequests = trim($_POST["message"] ?? "");


    //VALIDATION//

    if ($travelDate === "") {

        $errorMessage = "Please select your travel date.";

    } elseif ($numberOfTravellers < 1) {

        $errorMessage = "Please select the number of travellers.";

    } else {


        /* =========================================
           TOUR PACKAGE BOOKING
           ========================================= */

        if ($package) {

            if ($numberOfTravellers > (int) $package["max_travellers"]) {

                $errorMessage =
                    "The selected number of travellers exceeds the package limit.";

            } else {

                $totalAmount =
                    (float) $package["price"] * $numberOfTravellers;


                $bookingQuery = "
                    INSERT INTO bookings
                    (
                        user_id,
                        package_id,
                        accommodation_id,
                        transport_id,
                        travel_date,
                        number_of_travellers,
                        total_amount,
                        booking_status,
                        payment_status,
                        special_requests
                    )
                    VALUES
                    (?, ?, NULL, NULL, ?, ?, ?, 'pending', 'pending', ?)
                ";


                $stmt = $conn->prepare($bookingQuery);


                $stmt->bind_param(
                    "iisids",
                    $userId,
                    $packageId,
                    $travelDate,
                    $numberOfTravellers,
                    $totalAmount,
                    $specialRequests
                );


                if ($stmt->execute()) {

                    $successMessage =
                        "Your booking request has been submitted successfully.";

                } else {

                    $errorMessage =
                        "Something went wrong. Please try again.";

                }


                $stmt->close();

            }
        }


        /* =========================================
           ACCOMMODATION BOOKING
           ========================================= */

        elseif ($accommodation) {

            $totalAmount =
                (float) $accommodation["price_per_night"]
                * $numberOfTravellers;


            $bookingQuery = "
                INSERT INTO bookings
                (
                    user_id,
                    package_id,
                    accommodation_id,
                    transport_id,
                    travel_date,
                    number_of_travellers,
                    total_amount,
                    booking_status,
                    payment_status,
                    special_requests
                )
                VALUES
                (?, NULL, ?, NULL, ?, ?, ?, 'pending', 'pending', ?)
            ";


            $stmt = $conn->prepare($bookingQuery);


            $stmt->bind_param(
                "iisids",
                $userId,
                $accommodationId,
                $travelDate,
                $numberOfTravellers,
                $totalAmount,
                $specialRequests
            );


            if ($stmt->execute()) {

                $successMessage =
                    "Your booking request has been submitted successfully.";

            } else {

                $errorMessage =
                    "Something went wrong. Please try again.";

            }


            $stmt->close();

        }


        /* =========================================
           TRANSPORT BOOKING
           ========================================= */

        elseif ($transport) {

            $totalAmount =
                (float) $transport["price_per_day"]
                * $numberOfTravellers;


            $bookingQuery = "
                INSERT INTO bookings
                (
                    user_id,
                    package_id,
                    accommodation_id,
                    transport_id,
                    travel_date,
                    number_of_travellers,
                    total_amount,
                    booking_status,
                    payment_status,
                    special_requests
                )
                VALUES
                (?, NULL, NULL, ?, ?, ?, ?, 'pending', 'pending', ?)
            ";


            $stmt = $conn->prepare($bookingQuery);


            $stmt->bind_param(
                "iisids",
                $userId,
                $transportId,
                $travelDate,
                $numberOfTravellers,
                $totalAmount,
                $specialRequests
            );


            if ($stmt->execute()) {

                $successMessage =
                    "Your transport booking request has been submitted successfully.";

            } else {

                $errorMessage =
                    "Something went wrong. Please try again.";

            }


            $stmt->close();

        }

    }
}


/* =========================================
   LOAD PAGE
   ========================================= */

require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

<section class="booking-page">

<div class="container">


    <!-- PAGE HEADER -->

    <div class="booking-header">

        <p class="section-tagline">
            PLAN YOUR JOURNEY
        </p>

        <h1>
            Let's plan your Sri Lankan adventure.
        </h1>

        <p>
            Tell us a little about your trip and we'll help
            you create a memorable journey.
        </p>

    </div>


    <!-- SUCCESS -->

    <?php if ($successMessage !== ""): ?>

        <div class="auth-message auth-success">

            <?php echo htmlspecialchars($successMessage); ?>

        </div>

    <?php endif; ?>


    <!-- ERROR -->

    <?php if ($errorMessage !== ""): ?>

        <div class="auth-message auth-error">

            <?php echo htmlspecialchars($errorMessage); ?>

        </div>

    <?php endif; ?>


    
         <!-- =========================================
     SELECTED TOUR PACKAGE
     ========================================= -->
         
    <?php if ($package): ?>

        <div class="selected-package">

            <div class="selected-package-image">

                <img
                    src="../assets/images/<?php echo htmlspecialchars($package["image"]); ?>"
                    alt="<?php echo htmlspecialchars($package["package_name"]); ?>"
                >

            </div>


            <div class="selected-package-info">

                <p class="selected-package-label">
                    YOUR SELECTED PACKAGE
                </p>

                <h2>
                    <?php echo htmlspecialchars($package["package_name"]); ?>
                </h2>

                <p class="selected-package-location">
                    <?php echo htmlspecialchars($package["destination_name"]); ?>
                </p>


                <div class="selected-package-meta">

                    <span>
                        <?php echo htmlspecialchars($package["package_type"]); ?>
                    </span>

                    <span>
                        <?php echo htmlspecialchars($package["duration_days"]); ?>
                        Days
                    </span>

                    <span>
                        LKR <?php echo number_format($package["price"]); ?>
                        / Person
                    </span>

                </div>

            </div>

        </div>

    <?php endif; ?>


    <!-- =========================================
         SELECTED ACCOMMODATION
         ========================================= -->

    <?php if ($accommodation): ?>

        <div class="selected-package">

            <div class="selected-package-image">

                <img
                    src="../assets/images/<?php echo htmlspecialchars($accommodation["image"]); ?>"
                    alt="<?php echo htmlspecialchars($accommodation["name"]); ?>"
                >

            </div>


            <div class="selected-package-info">

                <p class="selected-package-label">
                    YOUR SELECTED STAY
                </p>

                <h2>
                    <?php echo htmlspecialchars($accommodation["name"]); ?>
                </h2>

                <p class="selected-package-location">
                    <?php echo htmlspecialchars($accommodation["destination_name"]); ?>
                </p>


                <div class="selected-package-meta">

                    <span>
                        <?php echo htmlspecialchars($accommodation["accommodation_type"]); ?>
                    </span>

                    <span>
                        ★ <?php echo htmlspecialchars($accommodation["rating"]); ?>
                    </span>

                    <span>
                        LKR <?php echo number_format($accommodation["price_per_night"]); ?>
                        / Night
                    </span>

                </div>

            </div>

        </div>

    <?php endif; ?>


    
         <!-- =========================================
     SELECTED TRANSPORT
     ========================================= -->
         

    <?php if ($transport): ?>

        <div class="selected-package">

            <div class="selected-package-image">

                <?php if (!empty($transport["image"])): ?>

                    <img
                        src="../assets/images/<?php echo htmlspecialchars($transport["image"]); ?>"
                        alt="<?php echo htmlspecialchars($transport["service_name"]); ?>"
                    >

                <?php endif; ?>

            </div>


            <div class="selected-package-info">

                <p class="selected-package-label">
                    YOUR SELECTED TRANSPORT
                </p>

                <h2>
                    <?php echo htmlspecialchars($transport["service_name"]); ?>
                </h2>

                <p class="selected-package-location">
                    <?php echo htmlspecialchars($transport["transport_type"]); ?>
                </p>


                <div class="selected-package-meta">

                    <span>
                        <?php echo htmlspecialchars($transport["capacity"]); ?>
                        Travellers
                    </span>

                    <span>
                        LKR <?php echo number_format($transport["price_per_day"]); ?>
                        / Day
                    </span>

                </div>

            </div>

        </div>

    <?php endif; ?>


    <!-- =========================================
     BOOKING FORM
     ========================================= -->

    <?php if ($successMessage === ""): ?>

        <div class="booking-form-wrapper">

            <form method="POST" action="">


                <!-- PACKAGE ID -->

                <?php if ($package): ?>

                    <input
                        type="hidden"
                        name="package_id"
                        value="<?php echo $package["package_id"]; ?>"
                    >

                <?php endif; ?>


                <!-- ACCOMMODATION ID -->

                <?php if ($accommodation): ?>

                    <input
                        type="hidden"
                        name="accommodation_id"
                        value="<?php echo $accommodation["accommodation_id"]; ?>"
                    >

                <?php endif; ?>


                <!-- TRANSPORT ID -->

                <?php if ($transport): ?>

                    <input
                        type="hidden"
                        name="transport_id"
                        value="<?php echo $transport["transport_id"]; ?>"
                    >

                <?php endif; ?>


                <!-- USER DETAILS -->

                <div class="form-row">

                    <div class="form-group">

                        <label>
                            Full Name
                        </label>

                        <input
                           type="text"
                           name="full_name"
                           value="<?php echo htmlspecialchars($_SESSION["full_name"]); ?>"
                           required
>

                    </div>


                    <div class="form-group">

                        <label>
                            Email Address
                        </label>

                        <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($_SESSION["email"]); ?>"
                        required
>
                    </div>

                </div>


                <!-- TRAVEL DETAILS -->

                <div class="form-row">

                    <div class="form-group">

                        <label for="travel-date">
                            Preferred Travel Date
                        </label>

                        <input
                            type="date"
                            id="travel-date"
                            name="travel_date"
                            min="<?php echo date("Y-m-d"); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="travellers">
                            Number of Travellers
                        </label>

                        <select
                            id="travellers"
                            name="travellers"
                            required
                        >

                            <option value="">
                                Select travellers
                            </option>

                            <?php

                            if ($package) {

                                $maxTravellers =
                                    (int) $package["max_travellers"];

                            } elseif ($transport) {

                                $maxTravellers =
                                    (int) $transport["capacity"];

                            } else {

                                $maxTravellers = 10;

                            }

                            for (
                                $i = 1;
                                $i <= $maxTravellers;
                                $i++
                            ):

                            ?>

                                <option value="<?php echo $i; ?>">

                                    <?php echo $i; ?>

                                    <?php echo ($i == 1)
                                        ? " Traveller"
                                        : " Travellers"; ?>

                                </option>

                            <?php endfor; ?>

                        </select>

                    </div>

                </div>


                <!-- SPECIAL REQUESTS -->

                <div class="form-group">

                    <label for="message">
                        Special Requests
                    </label>

                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        placeholder="Tell us about any special requests..."
                    ></textarea>

                </div>


                <button
                    type="submit"
                    class="gt-btn gt-btn-primary"
                >
                    Send Booking Request
                </button>


            </form>

        </div>

    <?php endif; ?>


</div>

</section>

</main>


<?php require_once "../includes/footer.php"; ?>