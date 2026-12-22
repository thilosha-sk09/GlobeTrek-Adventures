<?php

session_start();

$pageTitle = "Register | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

$error = "";
$success = "";


//HANDLE REGISTRATION//

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";


    //Check required fields //

    if ($fullName === "" || $email === "" || $password === "") {

        $error = "Please fill in all required fields.";

    }

    // Check valid email //

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    }

    //Check password //

    elseif (strlen($password) < 6) {

        $error = "Password must be at least 6 characters.";

    }

    //Check password confirmation //

    elseif ($password !== $confirmPassword) {

        $error = "Passwords do not match.";

    }

    else {

        //Check whether email already exists //

        $checkQuery = "
            SELECT user_id
            FROM users
            WHERE email = ?
            LIMIT 1
        ";

        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();

        $checkResult = $checkStmt->get_result();


        if ($checkResult->num_rows > 0) {

            $error = "An account with this email already exists.";

        }

        else {

            //Secure password //

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            // Insert new customer //

            $insertQuery = "
                INSERT INTO users
                (full_name, email, password, role, phone)
                VALUES (?, ?, ?, 'customer', ?)
            ";

            $insertStmt = $conn->prepare($insertQuery);

            $insertStmt->bind_param(
                "ssss",
                $fullName,
                $email,
                $hashedPassword,
                $phone
            );


            if ($insertStmt->execute()) {

                $success = "Account created successfully. You can now log in.";

            }

            else {

                $error = "Registration failed. Please try again.";

            }

            $insertStmt->close();

        }

        $checkStmt->close();

    }

}

?>


<main>

    <section class="auth-page">

        <div class="auth-container">


            <!-- LEFT SIDE -->

            <div class="auth-intro">

                <p class="section-tagline">
                    WELCOME TO GLOBETREK
                </p>

                <h1>
                    Start your Sri Lankan journey.
                </h1>

                <p>
                    Create your GlobeTrek account and start
                    planning unforgettable experiences across
                    Sri Lanka.
                </p>

            </div>


            <!-- REGISTER FORM -->

            <div class="auth-form-wrapper">

                <p class="auth-form-label">
                    CREATE YOUR ACCOUNT
                </p>

                <h2>
                    Register
                </h2>


                <?php if ($error !== ""): ?>

                    <div class="auth-message auth-error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>

                <?php endif; ?>


                <?php if ($success !== ""): ?>

                    <div class="auth-message auth-success">
                        <?php echo htmlspecialchars($success); ?>
                    </div>

                <?php endif; ?>


                <form method="POST" action="" id="registerForm">


                    <div class="form-group">

                        <label for="full_name">
                            Full Name
                        </label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            placeholder="Enter your full name"
                            value="<?php echo htmlspecialchars($_POST["full_name"] ?? ""); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="email">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="phone">
                            Phone Number
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="Enter your phone number"
                            value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"
                        >

                    </div>


                    <div class="form-row">


                        <div class="form-group">

                            <label for="password">
                                Password
                            </label>

                            <input
                                type="password"
                                id="confirm_password"
                                name="password"
                                placeholder="Create a password"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="confirm_password">
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Confirm password"
                                required
                            >

                        </div>


                    </div>


                    <button
                        type="submit"
                        class="gt-btn gt-btn-primary auth-submit"
                    >
                        Create Account
                    </button>


                </form>


                <p class="auth-switch">

                    Already have an account?

                    <a href="login.php">
                        Login
                    </a>

                </p>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>

<script src="../assets/js/script.js"></script>