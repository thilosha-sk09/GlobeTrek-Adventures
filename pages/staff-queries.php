<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "staff"
) {
    header("Location: ../index.php");
    exit;
}

require_once "../config/database.php";

$pageTitle = "Customer Queries | GlobeTrek Adventures";

$message = "";


// RESPOND TO QUERY //

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $queryId = (int) ($_POST["query_id"] ?? 0);
    $response = trim($_POST["response"] ?? "");
    $status = $_POST["status"] ?? "processing";

    $allowedStatuses = [
        "open",
        "processing",
        "resolved"
    ];

    if (
        $queryId > 0 &&
        $response !== "" &&
        in_array($status, $allowedStatuses, true)
    ) {

        $stmt = $conn->prepare("
            UPDATE queries
            SET
                response = ?,
                status = ?,
                responded_at = NOW()
            WHERE query_id = ?
        ");

        $stmt->bind_param(
            "ssi",
            $response,
            $status,
            $queryId
        );

        if ($stmt->execute()) {

            $message = "Customer query updated successfully.";

        } else {

            $message = "Unable to update the query.";

        }

        $stmt->close();

    } else {

        $message = "Please enter a response and select a valid status.";

    }

}


//GET CUSTOMER QUERIES//

$queryResult = $conn->query("

    SELECT
        q.query_id,
        q.subject,
        q.message,
        q.response,
        q.status,
        q.created_at,
        q.responded_at,

        u.full_name,
        u.email,
        u.phone

    FROM queries q

    INNER JOIN users u
        ON q.user_id = u.user_id

    ORDER BY q.created_at DESC

");


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="staff-queries-page">


        <!-- HERO -->

        <div class="staff-queries-hero">

            <div class="container">

                <p class="section-tagline">
                    CUSTOMER SUPPORT
                </p>

                <h1>
                    Customer Queries
                </h1>

                <p>
                    Review customer enquiries and respond to
                    their questions and requests.
                </p>

            </div>

        </div>


        <div class="container">


            <?php if ($message !== ""): ?>

                <div class="staff-query-message">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>


            <?php if ($queryResult && $queryResult->num_rows > 0): ?>


                <div class="staff-query-list">


                    <?php while ($query = $queryResult->fetch_assoc()): ?>


                        <article class="staff-query-card">


                            <!-- QUERY HEADER -->

                            <div class="staff-query-top">

                                <div>

                                    <span class="staff-query-number">
                                        QUERY #<?php echo $query["query_id"]; ?>
                                    </span>

                                    <h2>
                                        <?php
                                        echo htmlspecialchars(
                                            $query["subject"]
                                        );
                                        ?>
                                    </h2>

                                </div>


                                <span class="staff-query-status">

                                    <?php
                                    echo htmlspecialchars(
                                        $query["status"]
                                    );
                                    ?>

                                </span>

                            </div>


                            <!-- CUSTOMER -->

                            <div class="staff-query-customer">

                                <strong>
                                    <?php
                                    echo htmlspecialchars(
                                        $query["full_name"]
                                    );
                                    ?>
                                </strong>

                                <span>
                                    <?php
                                    echo htmlspecialchars(
                                        $query["email"]
                                    );
                                    ?>
                                </span>

                                <span>
                                    <?php
                                    echo htmlspecialchars(
                                        $query["phone"]
                                    );
                                    ?>
                                </span>

                            </div>


                            <!-- MESSAGE -->

                            <div class="staff-query-message-box">

                                <span>
                                    CUSTOMER MESSAGE
                                </span>

                                <p>
                                    <?php
                                    echo nl2br(
                                        htmlspecialchars(
                                            $query["message"]
                                        )
                                    );
                                    ?>
                                </p>

                            </div>


                            <!-- RESPONSE FORM -->

                            <form
                                method="POST"
                                class="staff-query-response"
                            >

                                <input
                                    type="hidden"
                                    name="query_id"
                                    value="<?php
                                    echo $query["query_id"];
                                    ?>"
                                >


                                <label>
                                    Staff Response
                                </label>

                                <textarea
                                    name="response"
                                    rows="4"
                                    placeholder="Write your response to the customer..."
                                    required
                                ><?php
                                echo htmlspecialchars(
                                    $query["response"] ?? ""
                                );
                                ?></textarea>


                                <div class="staff-query-form-bottom">


                                    <select name="status">

                                        <option
                                            value="open"
                                            <?php
                                            echo $query["status"] === "open"
                                                ? "selected"
                                                : "";
                                            ?>
                                        >
                                            Open
                                        </option>

                                        <option
                                            value="processing"
                                            <?php
                                            echo $query["status"] === "processing"
                                                ? "selected"
                                                : "";
                                            ?>
                                        >
                                            Processing
                                        </option>

                                        <option
                                            value="resolved"
                                            <?php
                                            echo $query["status"] === "resolved"
                                                ? "selected"
                                                : "";
                                            ?>
                                        >
                                            Resolved
                                        </option>

                                    </select>


                                    <button type="submit">
                                        Save Response →
                                    </button>


                                </div>

                            </form>


                        </article>


                    <?php endwhile; ?>


                </div>


            <?php else: ?>


                <div class="staff-no-queries">

                    <div>
                        ?
                    </div>

                    <h2>
                        No Customer Queries
                    </h2>

                    <p>
                        Customer enquiries will appear here when submitted.
                    </p>

                </div>


            <?php endif; ?>


            <div class="staff-queries-back">

                <a href="staff-dashboard.php">
                    ← Back to Staff Dashboard
                </a>

            </div>


        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>