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

$pageTitle = "Booking Management | GlobeTrek Adventures";


/* =========================================
   GET BOOKINGS
   ========================================= */

$bookingQuery = "
    SELECT
        b.booking_id,
        b.travel_date,
        b.number_of_travellers,
        b.total_amount,
        b.booking_status,
        b.payment_status,

        u.full_name,
        u.email,

        tp.package_name,

        a.name AS accommodation_name,

        ts.service_name AS transport_name

    FROM bookings b

    LEFT JOIN users u
        ON b.user_id = u.user_id

    LEFT JOIN tour_packages tp
        ON b.package_id = tp.package_id

    LEFT JOIN accommodations a
        ON b.accommodation_id = a.accommodation_id

    LEFT JOIN transport_services ts
        ON b.transport_id = ts.transport_id

    ORDER BY b.booking_id DESC
";

$bookingResult = $conn->query($bookingQuery);


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="admin-bookings-page">

        <div class="container">


            <!-- HEADER -->

            <div class="admin-bookings-header">

                <p class="section-tagline">
                    ADMIN PORTAL
                </p>

                <h1>
                    Booking Management
                </h1>

                <p>
                    Monitor customer bookings, travel details,
                    payment status and booking progress.
                </p>

            </div>


            <!-- BOOKINGS PANEL -->

            <div class="admin-bookings-panel">

                <div class="admin-bookings-panel-header">

                    <div>

                        <p class="section-tagline">
                            ALL BOOKINGS
                        </p>

                        <h2>
                            Customer Bookings
                        </h2>

                    </div>


                    <a href="admin-dashboard.php"
                       class="gt-btn gt-btn-primary">

                        ← Admin Dashboard

                    </a>

                </div>


                <!-- BOOKINGS TABLE -->

                <div class="admin-bookings-table-wrapper">

                    <table class="admin-bookings-table">

                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Customer</th>

                                <th>Package</th>

                                <th>Accommodation</th>

                                <th>Transport</th>

                                <th>Travel Date</th>

                                <th>Travellers</th>

                                <th>Amount</th>

                                <th>Booking Status</th>

                                <th>Payment</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php if ($bookingResult && $bookingResult->num_rows > 0): ?>

                                <?php while ($booking = $bookingResult->fetch_assoc()): ?>

                                    <tr>


                                        <!-- BOOKING ID -->

                                        <td>

                                            <?php
                                            echo (int) $booking["booking_id"];
                                            ?>

                                        </td>


                                        <!-- CUSTOMER -->

                                        <td>

                                            <strong>
                                                <?php
                                                echo htmlspecialchars(
                                                    $booking["full_name"] ?? "Unknown"
                                                );
                                                ?>
                                            </strong>

                                            <small>
                                                <?php
                                                echo htmlspecialchars(
                                                    $booking["email"] ?? ""
                                                );
                                                ?>
                                            </small>

                                        </td>


                                        <!-- PACKAGE -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars(
                                                $booking["package_name"]
                                                ?? "Not selected"
                                            );
                                            ?>

                                        </td>


                                        <!-- ACCOMMODATION -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars(
                                                $booking["accommodation_name"]
                                                ?? "Not selected"
                                            );
                                            ?>

                                        </td>


                                        <!-- TRANSPORT -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars(
                                                $booking["transport_name"]
                                                ?? "Not selected"
                                            );
                                            ?>

                                        </td>


                                        <!-- TRAVEL DATE -->

                                        <td>

                                            <?php

                                            if (!empty($booking["travel_date"])) {

                                                echo date(
                                                    "d M Y",
                                                    strtotime(
                                                        $booking["travel_date"]
                                                    )
                                                );

                                            } else {

                                                echo "Not set";

                                            }

                                            ?>

                                        </td>


                                        <!-- TRAVELLERS -->

                                        <td>

                                            <?php
                                            echo (int)
                                                $booking["number_of_travellers"];
                                            ?>

                                        </td>


                                        <!-- AMOUNT -->

                                        <td>

                                            LKR
                                            <?php
                                            echo number_format(
                                                (float)
                                                $booking["total_amount"],
                                                2
                                            );
                                            ?>

                                        </td>


                                        <!-- BOOKING STATUS -->

                                        <td>

                                            <span class="admin-booking-status">

                                                <?php

                                                echo htmlspecialchars(
                                                    ucfirst(
                                                        str_replace(
                                                            "_",
                                                            " ",
                                                            $booking["booking_status"]
                                                            ?? "pending"
                                                        )
                                                    )
                                                );

                                                ?>

                                            </span>

                                        </td>


                                        <!-- PAYMENT STATUS -->

                                        <td>

                                            <span class="admin-payment-status">

                                                <?php

                                                echo htmlspecialchars(
                                                    ucfirst(
                                                        str_replace(
                                                            "_",
                                                            " ",
                                                            $booking["payment_status"]
                                                            ?? "pending"
                                                        )
                                                    )
                                                );

                                                ?>

                                            </span>

                                        </td>


                                    </tr>

                                <?php endwhile; ?>


                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="10"
                                        class="admin-no-bookings"
                                    >

                                        No bookings found.

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</main>


<?php require_once __DIR__ . "/../includes/footer.php"; ?>