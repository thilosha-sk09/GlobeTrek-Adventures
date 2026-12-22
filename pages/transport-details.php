<?php

$pageTitle = "Transport Details | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET TRANSPORT ID
   ========================================= */

$transportId = isset($_GET["id"])
    ? (int) $_GET["id"]
    : 0;

$transport = null;


/* =========================================
   GET TRANSPORT DETAILS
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
   NOT FOUND
   ========================================= */

if (!$transport) {

    header("Location: transport.php");
    exit;

}


/* =========================================
   TRANSPORT IMAGES
   ========================================= */

$transportImages = [
    1 => "tp1.jpg",
    2 => "tp2.jpg",
    3 => "tp3.jpg",
    4 => "tp4.jpg",
    5 => "tp5.jpg",
    6 => "tp6.jpg"
];

$transportImage =
    $transportImages[$transport["transport_id"]]
    ?? "tp1.jpg";

?>


<main>

    <section class="transport-details-page">

        <div class="container">


            <!-- BACK -->

            <a
                href="transport.php"
                class="transport-back-link"
            >
                ← Back to Transport
            </a>


            <div class="transport-details-card">


                <!-- =========================
                     IMAGE
                     ========================= -->

                <div class="transport-details-image">

                    <img
                        src="../assets/images/Transport/<?php echo $transportImage; ?>"
                        alt="<?php echo htmlspecialchars($transport["service_name"]); ?>"
                    >

                </div>


                <!-- =========================
                     CONTENT
                     ========================= -->

                <div class="transport-details-content">


                    <span class="transport-type">

                        <?php
                        echo htmlspecialchars(
                            $transport["transport_type"]
                        );
                        ?>

                    </span>


                    <h1>

                        <?php
                        echo htmlspecialchars(
                            $transport["service_name"]
                        );
                        ?>

                    </h1>


                    <p class="transport-details-description">

                        <?php
                        echo htmlspecialchars(
                            $transport["description"]
                        );
                        ?>

                    </p>


                    <!-- INFO -->

                    <div class="transport-details-info">


                        <div>

                            <span>
                                Capacity
                            </span>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $transport["capacity"]
                                );
                                ?>

                                Travellers

                            </strong>

                        </div>


                        <div>

                            <span>
                                Price
                            </span>

                            <strong>

                                LKR
                                <?php
                                echo number_format(
                                    $transport["price_per_day"]
                                );
                                ?>

                                / Day

                            </strong>

                        </div>


                    </div>


                    <!-- FEATURES -->

                    <div class="transport-details-features">

                        <h3>
                            Features
                        </h3>


                        <div class="transport-features">

                            <?php

                            $features = explode(
                                ",",
                                $transport["features"]
                            );

                            ?>


                            <?php foreach ($features as $feature): ?>

                                <span>

                                    <?php
                                    echo htmlspecialchars(
                                        trim($feature)
                                    );
                                    ?>

                                </span>

                            <?php endforeach; ?>

                        </div>

                    </div>


                    <!-- ACTION -->

                    <a
                        href="booking.php?transport_id=<?php echo (int) $transport["transport_id"]; ?>"
                        class="gt-btn gt-btn-primary"
                    >
                        Add to Your Trip →

                    </a>


                </div>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>