<?php

session_start();

$pageTitle = "Login | GlobeTrek Adventures";

require_once "../config/database.php";

$error = "";


//HANDLE LOGIN//

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";


    if ($email === "" || $password === "") {

        $error = "Please enter your email and password.";

    } else {

        $query = "
            SELECT user_id, full_name, email, password, role
            FROM users
            WHERE email = ?
            LIMIT 1
        ";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();


        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();


            if (password_verify($password, $user["password"])) {

                /* Store user information in session */

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];


                // Redirect //

                // ROLE-BASED REDIRECT //

$redirect = $_GET["redirect"] ?? "";

if ($redirect !== "") {

    // If the user was trying to access a specific page,
    // return them there after login.
    header("Location: " . $redirect);
    exit;

}


//Otherwise, send user to their dashboard //

if ($_SESSION["role"] === "admin") {

    header("Location: admin-dashboard.php");
    exit;

}

if ($_SESSION["role"] === "staff") {

    header("Location: staff-dashboard.php");
    exit;

}


//Customer //

header("Location: customer-dashboard.php");
exit;

            } else {

                $error = "Invalid email or password.";

            }

        } else {

            $error = "Invalid email or password.";

        }

        $stmt->close();

    }

}


require_once "../includes/header.php";
require_once "../includes/navbar.php";



?>


<main>

    <section class="auth-page">

        <div class="auth-container">


            <!-- LEFT SIDE -->

            <div class="auth-intro">

                <p class="section-tagline">
                    WELCOME BACK
                </p>

                <h1>
                    Your journey starts here.
                </h1>

                <p>
                    Login to your GlobeTrek account and
                    continue planning your perfect Sri Lankan
                    adventure.
                </p>

            </div>


            <!-- LOGIN FORM -->

            <div class="auth-form-wrapper">

                <p class="auth-form-label">
                    SIGN IN TO GLOBETREK
                </p>

                <h2>
                    Login
                </h2>


                <?php if ($error !== ""): ?>

                    <div class="auth-message auth-error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>

                <?php endif; ?>


                <form method="POST" action="">


                    <div class="form-group">

                        <label for="email">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                    </div>


                    <button
                        type="submit"
                        class="gt-btn gt-btn-primary auth-submit"
                    >
                        Login
                    </button>


                </form>


                <p class="auth-switch">

                    Don't have an account?

                    <a href="register.php">
                        Register
                    </a>

                </p>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>