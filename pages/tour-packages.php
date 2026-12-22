<?php

$pageTitle = "Tour Packages | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>

<main>

    <!-- Tour Packages -->
<section class="packages-section">

    <div class="container">

        <div class="package-heading">
            <p class="section-tagline">EXPLORE OUR JOURNEYS</p>

            <h2>
                Trips made for every kind of traveller.
            </h2>

            <p>
                Carefully planned journeys designed to help you
                experience Sri Lanka your way.
            </p>
        </div>


        <div class="package-carousel">

            <!-- Left Arrow -->
            <button class="package-arrow package-prev" type="button">
                &#8249;
            </button>


            <!-- Package Track -->
            <div class="package-window">

                <div class="package-track">

                    <?php

                    $packageQuery = "
                        SELECT 
                            tp.*,d.name AS destination_name FROM tour_packages 
                            tp LEFT JOIN destinations d ON 
                            tp.destination_id = d.destination_id WHERE 
                            tp.status = 'active' ORDER BY 
                            tp.package_id ASC
                    ";

                    $packageResult = $conn->query($packageQuery);

                    if ($packageResult && $packageResult->num_rows > 0):

                        while ($package = $packageResult->fetch_assoc()):

                    ?>

                        <a
    href="package-details.php?id=<?php echo $package['package_id']; ?>"
    class="package-card"
>

    <div class="package-image">

        <img
            src="../assets/images/<?php echo htmlspecialchars($package['image']); ?>"
            alt="<?php echo htmlspecialchars($package['package_name']); ?>"
        >

        <div class="package-overlay">

            <p>
                <?php echo htmlspecialchars($package['package_type']); ?>
            </p>

            <h3>
                <?php echo htmlspecialchars($package['package_name']); ?>
            </h3>

            <span>
                <?php echo htmlspecialchars($package['duration_days']); ?> Days
            </span>

        </div>

    </div>

</a>

                    <?php

                        endwhile;

                    else:

                    ?>

                        <p>No tour packages available.</p>

                    <?php endif; ?>

                </div>

            </div>


            <!-- Right Arrow -->
            <button class="package-arrow package-next" type="button">
                &#8250;
            </button>

        </div>

    </div>

</section>



<script>

const track = document.querySelector(".package-track");
const nextButton = document.querySelector(".package-next");
const prevButton = document.querySelector(".package-prev");
const cards = document.querySelectorAll(".package-card");

let currentPosition = 0;


/* Number of cards visible at once */

function getVisibleCards() {

    if (window.innerWidth <= 600) {
        return 1;
    }

    if (window.innerWidth <= 900) {
        return 2;
    }

    return 4;
}


/* Move carousel */

function updateCarousel() {

    const visibleCards = getVisibleCards();

    const maxPosition = Math.max(
        0,
        cards.length - visibleCards
    );

    if (currentPosition > maxPosition) {
        currentPosition = maxPosition;
    }

    if (currentPosition < 0) {
        currentPosition = 0;
    }

    const movePercentage = 100 / visibleCards;

    track.style.transform =
        "translateX(-" +
        (currentPosition * movePercentage) +
        "%)";
}


/* Next */

nextButton.addEventListener("click", function () {

    currentPosition++;

    updateCarousel();

});


/* Previous */

prevButton.addEventListener("click", function () {

    currentPosition--;

    updateCarousel();

});


/* Recalculate when screen size changes */

window.addEventListener("resize", function () {

    updateCarousel();

});


/* Initial position */

updateCarousel();

</script>


</main>

<?php require_once "../includes/footer.php"; ?>

