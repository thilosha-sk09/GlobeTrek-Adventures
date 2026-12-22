<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?redirect=contact.php");
    exit;
}

require_once "../config/database.php";

$pageTitle = "Contact Us | GlobeTrek Adventures";

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userId = (int) $_SESSION["user_id"];

    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($subject === "" || $message === "") {

        $errorMessage = "Please complete all required fields.";

    } else {

        $query = "
            INSERT INTO queries
            (
                user_id,
                subject,
                message,
                status
            )
            VALUES (?, ?, ?, 'open')
        ";

        $stmt = $conn->prepare($query);

        $stmt->bind_param(
            "iss",
            $userId,
            $subject,
            $message
        );

        if ($stmt->execute()) {
            $successMessage = "Your query has been submitted successfully. Our team will get back to you soon.";
        } else {
            $errorMessage = "Unable to submit your query. Please try again.";
        }

        $stmt->close();
    }
}

require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>

<main>

    <section class="contact-simple-hero">
        <div class="container">
            <p class="section-tagline">CONTACT GLOBETREK</p>

            <h1>Let's talk about your journey.</h1>

            <p>
                Have a question about our tours or travel services?
                We're here to help.
            </p>
        </div>
    </section>


    <section class="contact-simple-section">

        <div class="container">

            <div class="contact-simple-grid">

                <!-- LEFT -->
                <div class="contact-simple-info">

                    <p class="section-tagline">
                        GET IN TOUCH
                    </p>

                    <h2>We're here to help.</h2>

                    <p>
                        Contact our team for help with tours, accommodation,
                        transport or customised travel plans.
                    </p>

                    <div class="contact-detail">
                        <strong>Email</strong>
                        <span>hello@globetrekadventures.com</span>
                    </div>

                    <div class="contact-detail">
                        <strong>Phone</strong>
                        <span>+94 77 973 5567</span>
                    </div>

                    <div class="contact-detail">
                        <strong>Location</strong>
                        <span>Negombo, Sri Lanka</span>
                    </div>

                </div>


                <!-- RIGHT -->
                <div class="contact-simple-form">

                    <h2>Send us a message</h2>

                    <?php if ($successMessage !== ""): ?>

                        <div class="contact-success">
                            <?php echo htmlspecialchars($successMessage); ?>
                        </div>

                    <?php endif; ?>


                    <?php if ($errorMessage !== ""): ?>

                        <div class="contact-error">
                            <?php echo htmlspecialchars($errorMessage); ?>
                        </div>

                    <?php endif; ?>


                    <form method="POST">

                        <label for="subject">Subject</label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            placeholder="Enter your subject"
                            required
                        >


                        <label for="message">Your Message</label>

                        <textarea
                            id="message"
                            name="message"
                            rows="7"
                            placeholder="Write your message here..."
                            required
                        ></textarea>


                        <button
                            type="submit"
                            class="gt-btn gt-btn-primary"
                        >
                            Send Query →
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>

</main>

<?php require_once "../includes/footer.php"; ?>