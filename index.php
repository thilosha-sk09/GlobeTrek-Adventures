<?php

$pageTitle = "Home | GlobeTrek Adventures";

require_once "config/database.php";
require_once "includes/header.php";
require_once "includes/navbar.php";

?>


<main>

    <!-- =========================
         HERO SECTION
         ========================= -->

    <section class="hero-section">

        <div class="hero-overlay"></div>

        <div class="container hero-content">

            <p class="hero-tagline">
                WELCOME TO GLOBETREK
            </p>

            <h1>
                Sri Lanka Is<br>
                <span>Waiting.</span>
            </h1>

            <p class="hero-description">
                Find the places, stays and experiences that make your trip yours.
            </p>


            <!-- =========================
                 TRIP FINDER
                 ========================= -->

            <form
                class="trip-finder"
                action="pages/tour-packages.php"
                method="GET"
            >

                <div class="search-field">

                    <label for="destination">
                        Where do you want to go?
                    </label>

                    <input
                        type="text"
                        id="destination"
                        name="destination"
                        placeholder="Search a destination..."
                    >

                </div>


                <div class="search-field">

                    <label for="trip-type">
                        Trip type
                    </label>

                    <select
                        id="trip-type"
                        name="trip_type"
                    >

                        <option value="">
                            Choose a trip type
                        </option>

                        <option value="Adventure">
                            Adventure
                        </option>

                        <option value="Beach">
                            Beach
                        </option>

                        <option value="Cultural">
                            Cultural
                        </option>

                        <option value="Wildlife">
                            Wildlife
                        </option>

                        <option value="Family">
                            Family
                        </option>

                    </select>

                </div>


                <button
                    type="submit"
                    class="search-btn"
                >
                    Search
                </button>

            </form>


            <!-- =========================
                 HERO BUTTONS
                 ========================= -->

            <div class="hero-buttons">

                <a
                    href="pages/destinations.php"
                    class="btn btn-primary hero-btn"
                >
                    Explore Sri Lanka
                </a>


                <a
                    href="pages/customize-trip.php"
                    class="btn btn-outline-light hero-btn"
                >
                    Plan My Trip
                </a>

            </div>

        </div>

    </section>


    <!-- =========================
         POPULAR DESTINATIONS
         ========================= -->

    <section class="destinations-section">

        <div class="container">

            <div class="section-header">

                <p class="section-tagline">
                    EXPLORE THE ISLAND
                </p>

                <h2 class="section-heading">
                    Places worth getting lost in.
                </h2>

                <p class="section-subtitle">
                    Discover breathtaking landscapes, rich culture and unforgettable
                    experiences across Sri Lanka.
                </p>

            </div>


            <div class="destination-grid">

                <?php

                $destinationQuery = "
                    SELECT *
                    FROM destinations
                    ORDER BY destination_id ASC
                    LIMIT 8
                ";

                $destinationResult = $conn->query($destinationQuery);


                if (
                    $destinationResult &&
                    $destinationResult->num_rows > 0
                ):

                    while (
                        $destination =
                        $destinationResult->fetch_assoc()
                    ):

                ?>

                    <article class="destination-card">


                        <div class="destination-image">

                            <img
                                src="assets/images/<?php echo htmlspecialchars($destination['image']); ?>"
                                alt="<?php echo htmlspecialchars($destination['name']); ?>"
                            >

                        </div>


                        <div class="destination-info">

                            <p class="destination-location">
                                <?php
                                echo htmlspecialchars(
                                    $destination['location']
                                );
                                ?>
                            </p>


                            <h3>
                                <?php
                                echo htmlspecialchars(
                                    $destination['name']
                                );
                                ?>
                            </h3>


                            <p class="destination-description">
                                <?php
                                echo htmlspecialchars(
                                    $destination['description']
                                );
                                ?>
                            </p>


                            <a
                                href="pages/destinations.php?id=<?php echo (int) $destination['destination_id']; ?>"
                                class="destination-link"
                            >
                                Discover destination →
                            </a>

                        </div>

                    </article>

                <?php

                    endwhile;

                else:

                ?>

                    <p>
                        No destinations available at the moment.
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </section>


    <!-- =========================
         WHY CHOOSE GLOBETREK
         ========================= -->

    <section class="why-globetrek">

        <div class="container">

            <div class="section-header">

                <p class="section-tagline">
                    WHY GLOBETREK
                </p>

                <h2 class="section-heading">
                    Travel Sri Lanka, Your Way.
                </h2>

                <p class="section-subtitle">
                    From hidden gems to unforgettable experiences, we make exploring
                    Sri Lanka simple, comfortable and memorable.
                </p>

            </div>


            <div class="why-grid">


                <div class="why-card">

                    <div class="why-icon">
                        🗺️
                    </div>

                    <h3>
                        Handpicked Experiences
                    </h3>

                    <p>
                        Discover carefully selected places and experiences
                        that showcase the best of Sri Lanka.
                    </p>

                </div>


                <div class="why-card">

                    <div class="why-icon">
                        🏨
                    </div>

                    <h3>
                        Comfortable Stays
                    </h3>

                    <p>
                        Find comfortable accommodation options suited
                        to different travel styles and budgets.
                    </p>

                </div>


                <div class="why-card">

                    <div class="why-icon">
                        🚗
                    </div>

                    <h3>
                        Easy Transportation
                    </h3>

                    <p>
                        Make your journey easier with convenient
                        transportation options across the island.
                    </p>

                </div>


                <div class="why-card">

                    <div class="why-icon">
                        🧭
                    </div>

                    <h3>
                        Trips Made for You
                    </h3>

                    <p>
                        Create a journey around your interests,
                        preferences and the experiences you want.
                    </p>

                </div>


            </div>

        </div>

    </section>


    <!-- =========================
         TOUR PACKAGES INTRO
         ========================= -->

    <section class="tour-intro">

        <div class="tour-intro-container">


            <div class="tour-intro-content">

                <p class="section-tagline">
                    EXPLORE OUR JOURNEYS
                </p>

                <h2>
                    Journeys designed<br>
                    for every traveller.
                </h2>

                <p>
                    From peaceful escapes to unforgettable adventures,
                    discover carefully planned experiences across Sri Lanka.
                </p>


                <a
                    href="pages/tour-packages.php"
                    class="tour-explore"
                >

                    <span class="tour-explore-icon">
                        +
                    </span>

                    <span>
                        EXPLORE TOUR PACKAGES
                    </span>

                </a>

            </div>


            <div class="tour-intro-images">


                <div class="tour-image tour-image-one">

                    <img
                        src="assets/images/tour-intro-1.jpg"
                        alt="Sri Lanka travel experience"
                    >

                </div>


                <div class="tour-image tour-image-two">

                    <img
                        src="assets/images/tour-intro-2.jpg"
                        alt="Sri Lanka scenic journey"
                    >

                </div>


            </div>

        </div>

    </section>


</main>


<?php require_once "includes/footer.php"; ?>

</body>
</html>