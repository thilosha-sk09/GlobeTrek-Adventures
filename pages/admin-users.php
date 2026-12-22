<?php

session_start();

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

$pageTitle = "Manage Users | GlobeTrek Adventures";

$message = "";


/* =========================================
   UPDATE USER ROLE
   ========================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userId = (int) ($_POST["user_id"] ?? 0);
    $newRole = $_POST["role"] ?? "";

    $allowedRoles = ["customer", "staff", "admin"];

    if (
        $userId > 0 &&
        in_array($newRole, $allowedRoles, true)
    ) {

        /* Prevent admin from changing their own role */

        if ($userId === (int) $_SESSION["user_id"]) {

            $message = "You cannot change your own administrator role.";

        } else {

            $stmt = $conn->prepare("
                UPDATE users
                SET role = ?
                WHERE user_id = ?
            ");

            $stmt->bind_param(
                "si",
                $newRole,
                $userId
            );

            if ($stmt->execute()) {

                $message = "User role updated successfully.";

            } else {

                $message = "Unable to update the user role.";

            }

            $stmt->close();

        }

    }

}


/* =========================================
   GET USERS
   ========================================= */

$result = $conn->query("
    SELECT
        user_id,
        full_name,
        email,
        role,
        phone,
        created_at
    FROM users
    ORDER BY user_id ASC
");


require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>


<main>

    <section class="admin-users-page">

        <div class="container">


            <!-- HEADER -->

            <div class="admin-users-header">

                <p class="section-tagline">
                    USER MANAGEMENT
                </p>

                <h1>
                    Manage Users
                </h1>

                <p>
                    Manage customer and staff accounts within GlobeTrek.
                </p>

            </div>


            <?php if ($message !== ""): ?>

                <div class="admin-user-message">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php endif; ?>


            <!-- USERS TABLE -->

            <div class="admin-users-card">

                <div class="admin-users-table">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    ID
                                </th>

                                <th>
                                    Name
                                </th>

                                <th>
                                    Email
                                </th>

                                <th>
                                    Phone
                                </th>

                                <th>
                                    Role
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php while ($user = $result->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <?php echo $user["user_id"]; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user["full_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user["email"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user["phone"] ?? ""); ?>
                                    </td>

                                    <td>

                                        <span class="admin-role-badge">

                                            <?php echo htmlspecialchars($user["role"]); ?>

                                        </span>

                                    </td>

                                    <td>

                                        <?php if (
                                            $user["user_id"]
                                            !== (int) $_SESSION["user_id"]
                                        ): ?>

                                            <form
                                                method="POST"
                                                class="role-update-form"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="user_id"
                                                    value="<?php echo $user["user_id"]; ?>"
                                                >

                                                <select name="role">

                                                    <option
                                                        value="customer"
                                                        <?php
                                                        echo $user["role"] === "customer"
                                                            ? "selected"
                                                            : "";
                                                        ?>
                                                    >
                                                        Customer
                                                    </option>

                                                    <option
                                                        value="staff"
                                                        <?php
                                                        echo $user["role"] === "staff"
                                                            ? "selected"
                                                            : "";
                                                        ?>
                                                    >
                                                        Staff
                                                    </option>

                                                    <option
                                                        value="admin"
                                                        <?php
                                                        echo $user["role"] === "admin"
                                                            ? "selected"
                                                            : "";
                                                        ?>
                                                    >
                                                        Admin
                                                    </option>

                                                </select>

                                                <button type="submit">
                                                    Update
                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <span class="current-admin">
                                                Current Admin
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- BACK -->

            <div class="admin-users-back">

                <a
                    href="admin-dashboard.php"
                    class="gt-btn gt-btn-primary"
                >
                    ← Back to Dashboard
                </a>

            </div>


        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>