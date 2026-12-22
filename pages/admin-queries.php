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

$pageTitle = "Customer Queries | GlobeTrek Adventures";

require_once "../includes/header.php";
require_once "../includes/navbar.php";


/* =========================================
   GET CUSTOMER QUERIES
   ========================================= */

$querySql = "
    SELECT
        q.query_id,
        q.subject,
        q.message,
        q.status,
        q.response,
        q.created_at,
        q.responded_at,
        u.full_name,
        u.email
    FROM queries q
    LEFT JOIN users u
        ON q.user_id = u.user_id
    ORDER BY q.query_id DESC
";

$queryResult = $conn->query($querySql);

?>

<main>

    <section class="admin-queries-page">

        <div class="container">


            <!-- HEADER -->

            <div class="admin-queries-header">

                <p class="section-tagline">
                    ADMIN PORTAL
                </p>

                <h1>
                    Customer Queries
                </h1>

                <p>
                    Monitor customer enquiries and review
                    their current status.
                </p>

            </div>


            <!-- QUERY PANEL -->

            <div class="admin-queries-panel">

                <div class="admin-queries-panel-header">

                    <div>

                        <p class="section-tagline">
                            CUSTOMER SUPPORT
                        </p>

                        <h2>
                            Submitted Enquiries
                        </h2>

                    </div>

                    <a href="admin-dashboard.php"
                       class="gt-btn gt-btn-primary">

                        ← Admin Dashboard

                    </a>

                </div>


                <!-- QUERY LIST -->

                <div class="admin-query-list">

                    <?php if ($queryResult && $queryResult->num_rows > 0): ?>

                        <?php while ($query = $queryResult->fetch_assoc()): ?>

                            <article class="admin-query-card">


                                <div class="admin-query-top">

                                    <div>

                                        <span class="admin-query-id">
                                            Query <?php echo (int) $query["query_id"]; ?>
                                        </span>

                                        <h3>
                                            <?php echo htmlspecialchars($query["subject"]); ?>
                                        </h3>

                                    </div>


                                    <span class="admin-query-status">

                                        <?php
                                        echo htmlspecialchars(
                                            ucfirst(
                                                str_replace(
                                                    "_",
                                                    " ",
                                                    $query["status"] ?? "open"
                                                )
                                            )
                                        );
                                        ?>

                                    </span>

                                </div>


                                <div class="admin-query-customer">

                                    <strong>
                                        <?php echo htmlspecialchars($query["full_name"] ?? "Unknown Customer"); ?>
                                    </strong>

                                    <span>
                                        <?php echo htmlspecialchars($query["email"] ?? ""); ?>
                                    </span>

                                </div>


                                <div class="admin-query-message">

                                    <p>
                                        <?php echo nl2br(htmlspecialchars($query["message"])); ?>
                                    </p>

                                </div>


                                <?php if (!empty($query["response"])): ?>

                                    <div class="admin-query-response">

                                        <strong>
                                            Staff Response
                                        </strong>

                                        <p>
                                            <?php echo nl2br(htmlspecialchars($query["response"])); ?>
                                        </p>

                                    </div>

                                <?php endif; ?>


                                <div class="admin-query-date">

                                    Submitted:

                                    <?php

                                    if (!empty($query["created_at"])) {

                                        echo date(
                                            "d M Y, h:i A",
                                            strtotime($query["created_at"])
                                        );

                                    } else {

                                        echo "Not available";

                                    }

                                    ?>

                                </div>


                            </article>

                        <?php endwhile; ?>


                    <?php else: ?>

                        <div class="admin-no-queries">

                            <h3>
                                No Customer Queries
                            </h3>

                            <p>
                                There are currently no enquiries
                                submitted by customers.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </section>

</main>


<<?php require_once __DIR__ . "/../includes/footer.php"; ?>