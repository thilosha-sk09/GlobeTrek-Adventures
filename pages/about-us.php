<?php

$pageTitle = "About Us | GlobeTrek Adventures";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>

<main>

    <!-- =========================
         ABOUT HERO
         ========================= -->

    <section class="about-hero">

        <div class="about-hero-overlay"></div>

        <div class="container about-hero-content">

            <p class="section-tagline">
                ABOUT GLOBETREK
            </p>

            <h1>
                Discover Sri Lanka.<br>
                <span>Your Way.</span>
            </h1>

            <p>
                We create meaningful journeys that connect travellers
                with the beauty, culture and experiences of Sri Lanka.
            </p>

        </div>

    </section>


    <!-- =========================
         OUR STORY
         ========================= -->

    <section class="about-story">

        <div class="container about-story-grid">

            <div class="about-story-image">

                <img
                    src="../assets/images/Nature 1.jpg"
                    alt="Sri Lanka landscape"
                >

            </div>


            <div class="about-story-content">

                <p class="section-tagline">
                    OUR STORY
                </p>

                <h2>
                    More than a trip.<br>
                    A journey to remember.
                </h2>

                <p>
                    GlobeTrek Adventures is a Sri Lankan travel platform
                    created to make exploring the island simple,
                    comfortable and memorable.
                </p>

                <p>
                    From cultural landmarks and misty mountains to
                    golden beaches and wildlife experiences, we bring
                    different parts of Sri Lanka together in one place.
                </p>

                <p>
                    Whether you are looking for a planned tour or want
                    to create a journey around your own interests,
                    GlobeTrek helps you discover Sri Lanka your way.
                </p>

            </div>

        </div>

    </section>


    <!-- =========================
         WHAT WE OFFER
         ========================= -->

    <section class="about-offer">

        <div class="container">

            <div class="section-header">

                <p class="section-tagline">
                    WHAT WE OFFER
                </p>

                <h2 class="section-heading">
                    Everything you need for your journey.
                </h2>

                <p class="section-subtitle">
                    From choosing where to go to planning how you get there,
                    GlobeTrek brings your travel essentials together.
                </p>

            </div>


            <div class="about-offer-grid">


                <div class="about-offer-card">

                    <div class="about-offer-number">
                        01
                    </div>

                    <h3>
                        Tour Packages
                    </h3>

                    <p>
                        Explore carefully planned journeys covering
                        culture, adventure, beaches, wildlife and family travel.
                    </p>

                </div>


                <div class="about-offer-card">

                    <div class="about-offer-number">
                        02
                    </div>

                    <h3>
                        Accommodation
                    </h3>

                    <p>
                        Choose comfortable stays that suit different
                        destinations, travel styles and budgets.
                    </p>

                </div>


                <div class="about-offer-card">

                    <div class="about-offer-number">
                        03
                    </div>

                    <h3>
                        Transportation
                    </h3>

                    <p>
                        Make travelling around Sri Lanka easier with
                        convenient transportation options.
                    </p>

                </div>


                <div class="about-offer-card">

                    <div class="about-offer-number">
                        04
                    </div>

                    <h3>
                        Custom Trips
                    </h3>

                    <p>
                        Build a journey around your preferred destinations,
                        accommodation, transport and experiences.
                    </p>

                </div>


            </div>

        </div>

    </section>


    <!-- =========================
         WHY GLOBETREK
         ========================= -->

    <section class="about-values">

        <div class="container">

            <div class="about-values-inner">

                <div class="about-values-heading">

                    <p class="section-tagline">
                        WHY GLOBETREK
                    </p>

                    <h2>
                        Travel with freedom.<br>
                        Explore with confidence.
                    </h2>

                </div>


                <div class="about-values-list">

                    <div class="about-value">

                        <span>✦</span>

                        <div>

                            <h3>
                                Local Experiences
                            </h3>

                            <p>
                                Discover places and experiences that
                                showcase the character of Sri Lanka.
                            </p>

                        </div>

                    </div>


                    <div class="about-value">

                        <span>✦</span>

                        <div>

                            <h3>
                                Flexible Planning
                            </h3>

                            <p>
                                Choose from planned packages or customise
                                your journey around your preferences.
                            </p>

                        </div>

                    </div>


                    <div class="about-value">

                        <span>✦</span>

                        <div>

                            <h3>
                                Simple Booking
                            </h3>

                            <p>
                                Browse, select and manage your travel
                                arrangements through one platform.
                            </p>

                        </div>

                    </div>


                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         CTA
         ========================= -->

    <section class="about-cta">

        <div class="container">

            <p class="section-tagline">
                START EXPLORING
            </p>

            <h2>
                Your Sri Lankan adventure<br>
                is waiting.
            </h2>

            <div class="about-cta-buttons">

                <a
                    href="tour-packages.php"
                    class="gt-btn gt-btn-primary"
                >
                    Explore Tour Packages →
                </a>

                <a
                    href="customize-trip.php"
                    class="gt-btn gt-btn-outline"
                >
                    Create Your Trip
                </a>

            </div>

        </div>

    </section>

</main>


<?php require_once "../includes/footer.php"; ?>