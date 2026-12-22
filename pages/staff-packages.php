<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "staff") {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$pageTitle = "Manage Tour Packages | GlobeTrek Adventures";

$message = "";
$error = "";

/* =========================
   UPDATE PACKAGE
   ========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $packageId = (int) ($_POST["package_id"] ?? 0);
    $price = (float) ($_POST["price"] ?? 0);
    $duration = (int) ($_POST["duration_days"] ?? 0);
    $maxTravellers = (int) ($_POST["max_travellers"] ?? 0);
    $status = $_POST["status"] ?? "active";

    $allowedStatus = ["active", "inactive"];

    if (
        $packageId > 0 &&
        $price > 0 &&
        $duration > 0 &&
        $maxTravellers > 0 &&
        in_array($status, $allowedStatus)
    ) {

        $updateQuery = "
            UPDATE tour_packages
            SET price = ?,
                duration_days = ?,
                max_travellers = ?,
                status = ?
            WHERE package_id = ?
        ";

        $stmt = $conn->prepare($updateQuery);

        if ($stmt) {

            $stmt->bind_param(
                "diisi",
                $price,
                $duration,
                $maxTravellers,
                $status,
                $packageId
            );

            if ($stmt->execute()) {
                $message = "Tour package updated successfully.";
            } else {
                $error = "Unable to update the package.";
            }

            $stmt->close();

        } else {
            $error = "Database error occurred.";
        }

    } else {
        $error = "Please enter valid package details.";
    }
}


/* =========================
   GET ALL PACKAGES
   ========================= */

$packageQuery = "
    SELECT
        tp.package_id,
        tp.package_name,
        tp.package_type,
        tp.duration_days,
        tp.price,
        tp.max_travellers,
        tp.status,
        d.name AS destination_name
    FROM tour_packages tp
    LEFT JOIN destinations d
        ON tp.destination_id = d.destination_id
    ORDER BY tp.package_id ASC
";

$packageResult = $conn->query($packageQuery);

require_once "../includes/header.php";
require_once "../includes/navbar.php";
?>

<main>

    <!-- PAGE HEADER -->

    <section class="staff-package-hero">

        <div class="staff-package-hero-content">

            <p>STAFF PORTAL</p>

            <h1>Manage Tour Packages</h1>

            <span>
                Update package information and control package availability.
            </span>

        </div>

    </section>


    <!-- MANAGEMENT AREA -->

    <section class="staff-package-section">

        <div class="container">

            <?php if ($message): ?>

                <div class="package-alert success">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>


            <?php if ($error): ?>

                <div class="package-alert error">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>


            <div class="package-management-intro">

                <div>
                    <p class="section-tagline">PACKAGE MANAGEMENT</p>

                    <h2>Tour Package Information</h2>

                    <p>
                        Staff members can update pricing, duration,
                        traveller limits and package availability.
                    </p>
                </div>

                <a href="staff-dashboard.php" class="staff-back-btn">
                    ← Staff Dashboard
                </a>

            </div>


            <div class="staff-package-list">

                <?php if ($packageResult && $packageResult->num_rows > 0): ?>

                    <?php while ($package = $packageResult->fetch_assoc()): ?>

                        <article class="staff-package-item">

                            <div class="package-main-info">

                                <span class="package-number">
                                    PACKAGE <?php echo $package["package_id"]; ?>
                                </span>

                                <h3>
                                    <?php echo htmlspecialchars($package["package_name"]); ?>
                                </h3>

                                <p class="package-location">
                                    <?php echo htmlspecialchars($package["destination_name"]); ?>
                                    ·
                                    <?php echo htmlspecialchars($package["package_type"]); ?>
                                </p>

                            </div>


                            <form method="POST" class="package-edit-form">

                                <input
                                    type="hidden"
                                    name="package_id"
                                    value="<?php echo $package["package_id"]; ?>"
                                >


                                <div class="edit-field">

                                    <label>Price (LKR)</label>

                                    <input
                                        type="number"
                                        name="price"
                                        value="<?php echo htmlspecialchars($package["price"]); ?>"
                                        min="1"
                                        required
                                    >

                                </div>


                                <div class="edit-field">

                                    <label>Duration</label>

                                    <input
                                        type="number"
                                        name="duration_days"
                                        value="<?php echo htmlspecialchars($package["duration_days"]); ?>"
                                        min="1"
                                        required
                                    >

                                    <small>Days</small>

                                </div>


                                <div class="edit-field">

                                    <label>Max Travellers</label>

                                    <input
                                        type="number"
                                        name="max_travellers"
                                        value="<?php echo htmlspecialchars($package["max_travellers"]); ?>"
                                        min="1"
                                        required
                                    >

                                </div>


                                <div class="edit-field">

                                    <label>Status</label>

                                    <select name="status">

                                        <option
                                            value="active"
                                            <?php echo $package["status"] === "active" ? "selected" : ""; ?>
                                        >
                                            Active
                                        </option>

                                        <option
                                            value="inactive"
                                            <?php echo $package["status"] === "inactive" ? "selected" : ""; ?>
                                        >
                                            Inactive
                                        </option>

                                    </select>

                                </div>


                                <button type="submit" class="package-save-btn">
                                    Save Changes
                                </button>

                            </form>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="no-packages">
                        <h3>No tour packages found.</h3>
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>