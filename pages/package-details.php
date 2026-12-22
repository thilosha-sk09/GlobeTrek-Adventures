<?php

$pageTitle = "Tour Package | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET PACKAGE ID
   ========================================= */

$packageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;


/* =========================================
   GET PACKAGE DETAILS
   ========================================= */

$packageQuery = "
    SELECT 
        tp.*,
        d.name AS destination_name,
        d.location AS destination_location
    FROM tour_packages tp
    LEFT JOIN destinations d
        ON tp.destination_id = d.destination_id
    WHERE tp.package_id = ?
      AND tp.status = 'active'
    LIMIT 1
";

$stmt = $conn->prepare($packageQuery);
$stmt->bind_param("i", $packageId);
$stmt->execute();

$packageResult = $stmt->get_result();
$package = $packageResult->fetch_assoc();


/* =========================================
   PACKAGE NOT FOUND
   ========================================= */

if (!$package) {
    echo "<div style='padding:120px 20px; text-align:center;'>
            <h2>Tour package not found.</h2>
            <p>The package you are looking for is unavailable.</p>
            <a href='tour-packages.php'>Back to Tour Packages</a>
          </div>";
    exit;
}

?>

<main>

    <!-- =========================================
         PACKAGE DETAILS HERO
         ========================================= -->

    <section class="package-details">

        <div class="package-details-container">

            <!-- Image -->

            <div class="package-details-image">

                <img
                    src="../assets/images/<?php echo htmlspecialchars($package['image']); ?>"
                    alt="<?php echo htmlspecialchars($package['package_name']); ?>"
                >

            </div>


            <!-- Information -->

            <div class="package-details-content">

                <p class="package-details-type">
                    <?php echo htmlspecialchars($package['package_type']); ?>
                </p>

                <h1>
                    <?php echo htmlspecialchars($package['package_name']); ?>
                </h1>

                <p class="package-details-location">
                    <?php echo htmlspecialchars($package['destination_location'] ?? 'Sri Lanka'); ?>
                </p>


                <!-- Basic Information -->

                <div class="package-meta">

                    <div>
                        <strong>
                            <?php echo htmlspecialchars($package['duration_days']); ?>
                        </strong>
                        <span>Days</span>
                    </div>

                    <div>
                        <strong>
                            LKR <?php echo number_format($package['price']); ?>
                        </strong>
                        <span>Per Person</span>
                    </div>

                    <div>
                        <strong>
                            <?php echo htmlspecialchars($package['max_travellers']); ?>
                        </strong>
                        <span>Max Travellers</span>
                    </div>

                </div>


                <!-- Description -->

                <div class="package-details-block">

                    <h3>About this journey</h3>

                    <p>
                        <?php echo htmlspecialchars($package['description']); ?>
                    </p>

                </div>


                <!-- Activities -->

                <div class="package-details-block">

                    <h3>Experience includes</h3>

                    <p>
                        <?php echo htmlspecialchars($package['activities']); ?>
                    </p>

                </div>


                <!-- Button -->

                <a href="booking.php?package_id=<?php echo $package['package_id']; ?>"
   class="gt-btn gt-btn-primary">
    Book Now
</a>

            </div>

        </div>

    </section>

</main>


<?php

require_once "../includes/footer.php";

?>