<?php

/* Start session */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Find current page */
$currentPage = basename($_SERVER['PHP_SELF']);

/* User login information */
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? '';

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">

    <div class="container">

        <!-- Website Brand -->
        <a class="navbar-brand fw-bold" href="/GlobeTrek/index.php">
            GLOBETREK
        </a>


        <!-- Mobile Menu Button -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>


        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">


                <!-- HOME -->
                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>"
                        href="/GlobeTrek/index.php">

                        Home

                    </a>

                </li>


                <!-- ABOUT US -->
                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage == 'about.php') ? 'active' : ''; ?>"
                        href="/GlobeTrek/pages/about-us.php">

                        About Us

                    </a>

                </li>


                <!-- TOUR PACKAGES -->
                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage == 'tour-packages.php') ? 'active' : ''; ?>"
                        href="/GlobeTrek/pages/tour-packages.php">

                        Tour Packages

                    </a>

                </li>


                <!-- DESTINATIONS -->
                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage == 'destinations.php') ? 'active' : ''; ?>"
                        href="/GlobeTrek/pages/destinations.php">

                        Destinations

                    </a>

                </li>


                <!-- ACCOMMODATION -->
                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage == 'accommodations.php') ? 'active' : ''; ?>"
                        href="/GlobeTrek/pages/accommodations.php">

                        Accommodation

                    </a>

                </li>


                <!-- TRANSPORT -->
                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage == 'transport.php') ? 'active' : ''; ?>"
                        href="/GlobeTrek/pages/transport.php">

                        Transport

                    </a>

                </li>


                <!-- TRAVEL GUIDES -->
                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage == 'travel-guides.php') ? 'active' : ''; ?>"
                        href="/GlobeTrek/pages/travel-guides.php">

                        Travel Guides

                    </a>

                </li>


                <!-- CONTACT -->
                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage == 'contact.php') ? 'active' : ''; ?>"
                        href="/GlobeTrek/pages/contact.php">

                        Contact

                    </a>

                </li>


                <?php if ($isLoggedIn): ?>


                    <!-- CUSTOMER -->
                    <?php if ($userRole === 'customer'): ?>

                        <li class="nav-item">

                            <a
                                class="nav-link <?php echo ($currentPage == 'customer-dashboard.php') ? 'active' : ''; ?>"
                                href="/GlobeTrek/pages/customer-dashboard.php">

                                Dashboard

                            </a>

                        </li>


                        <li class="nav-item">

                            <a
                                class="nav-link <?php echo ($currentPage == 'my-bookings.php') ? 'active' : ''; ?>"
                                href="/GlobeTrek/pages/my-bookings.php">

                                My Bookings

                            </a>

                        </li>

                    <?php endif; ?>


                    <!-- STAFF -->
                    <?php if ($userRole === 'staff'): ?>

                        <li class="nav-item">

                            <a
                                class="nav-link <?php echo ($currentPage == 'staff-dashboard.php') ? 'active' : ''; ?>"
                                href="/GlobeTrek/pages/staff-dashboard.php">

                                Staff Dashboard

                            </a>

                        </li>

                    <?php endif; ?>


                    <!-- ADMIN -->
                    <?php if ($userRole === 'admin'): ?>

                        <li class="nav-item">

                            <a
                                class="nav-link <?php echo ($currentPage == 'admin-dashboard.php') ? 'active' : ''; ?>"
                                href="/GlobeTrek/pages/admin-dashboard.php">

                                Admin Dashboard

                            </a>

                        </li>

                    <?php endif; ?>


                    <!-- WELCOME -->

                    <li class="nav-item">

                        <span class="nav-link">

                            Welcome,
                            <?php echo htmlspecialchars($_SESSION['full_name']); ?>

                        </span>

                    </li>


                    <!-- LOGOUT -->

                    <li class="nav-item ms-lg-2">

                        <a
                            class="btn btn-primary px-3"
                            href="/GlobeTrek/pages/logout.php">

                            Logout

                        </a>

                    </li>


                <?php else: ?>


                    <!-- LOGIN / REGISTER -->

                    <li class="nav-item ms-lg-2">

                        <a
                            class="btn btn-primary px-3"
                            href="/GlobeTrek/pages/login.php">

                            Login / Register

                        </a>

                    </li>


                <?php endif; ?>


            </ul>

        </div>

    </div>

</nav>

    