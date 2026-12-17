<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solar quiz</title>

    <!-- Google Font: Orbitron -->
    
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assert/css/style.css?v=<?= filemtime('assert/css/style.css') ?>">
</head>
<body class="bg-black" data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="100" tabindex="0">

<!-- Navbar -->
<nav id="mainNav" class="navbar navbar-expand-lg navbar-dark fixed-top py-3">
    <div class="container-fluid px-4">

        <!-- logo + name -->
        <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
            <img src="assert/img/logo.png" alt="Logo" width="50" height="50"
                 class="rounded-circle object-fit-cover me-2">
            Solar System
        </a>

        <!-- Mobile button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- links -->
        <div class="collapse navbar-collapse mt-3 mt-lg-0 p-3 p-lg-0 rounded" id="mainMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2 gap-lg-4">
                <li class="nav-item">
                    <a class="nav-link text-uppercase small" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-uppercase small" href="#parts">Parts</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-logout btn-sm text-uppercase px-3" href="login.php">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero section -->
<section id="home" class="d-flex align-items-center bg-black min-vh-100 pt-5">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row align-items-center g-4">

            <!-- Left side: picture -->
            <div class="col-lg-6">
                <div class="ratio ratio-4x3">
                    <img src="assert/img/solar-system.png" alt="Solar System"
                         class="rounded object-fit-cover">
                </div>
            </div>

            <!-- Right side: heading + paragraphs -->
            <div class="col-lg-6">
                <div class="p-4 rounded">
                    <h1 class="display-5 fw-bold mb-3">What is the Solar System?</h1>

                    <p class="lead">
                        The Solar System is a group of objects in space that are held together by the Sun’s gravity.
                        It includes the Sun, eight planets, their moons, dwarf planets, asteroids, comets, and many smaller objects.
                    </p>
                    <p>
                        The Sun is at the center of the Solar System and provides light and heat to the planets.
                        The eight planets move around the Sun in paths called orbits, while moons move around planets.
                    </p>
                    <p>
                        Asteroids are small rocky objects that travel through space, while comets are made of ice, dust, and rock.
                        Gravity is the force that attracts objects toward one another and keeps the planets moving around the Sun.
                    </p>
                    <p>
                        All these objects together form our Solar System, which is part of the Milky Way Galaxy.
                    </p>
                    <p class="mb-0">
                        Let's explore each planet, read some case studies, and then test
                        what you learned with a short quiz.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Main parts of the Solar System -->
<section id="parts" class="bg-black py-5">
    <div class="container">

        <h2 class="display-6 fw-bold text-center mb-5">The Main Parts of the Solar System</h2>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="card part-card h-100 bg-black">
                    <div class="part-img ratio ratio-16x9 overflow-hidden">
                        <img src="assert/img/sun.png" alt="The Sun" class="card-img-top object-fit-contain">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">The Sun</h5>
                        <p class="card-text">The star that provides most of the Solar System's light and heat.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card part-card h-100 bg-black">
                    <div class="part-img ratio ratio-16x9 overflow-hidden">
                        <img src="assert/img/pla.png" alt="Planets" class="card-img-top object-fit-contain">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Planets</h5>
                        <p class="card-text">Eight large bodies that orbit the Sun.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card part-card h-100 bg-black">
                    <div class="part-img ratio ratio-16x9 overflow-hidden">
                        <img src="assert/img/moon.png" alt="Moons" class="card-img-top object-fit-contain">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Moons</h5>
                        <p class="card-text">Natural objects that orbit planets and some dwarf planets.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card part-card h-100 bg-black">
                    <div class="part-img ratio ratio-16x9 overflow-hidden">
                        <img src="assert/img/Dwarf Planets.png" alt="Dwarf Planets" class="card-img-top object-fit-contain">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Dwarf Planets</h5>
                        <p class="card-text">Objects such as Pluto that orbit the Sun but do not meet all the criteria for being classified as a full planet.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card part-card h-100 bg-black">
                    <div class="part-img ratio ratio-16x9 overflow-hidden">
                        <img src="assert/img/astorid.png" alt="Asteroids" class="card-img-top object-fit-contain">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Asteroids</h5>
                        <p class="card-text">Rocky objects that orbit the Sun.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card part-card h-100 bg-black">
                    <div class="part-img ratio ratio-16x9 overflow-hidden">
                        <img src="assert/img/comeic.png" alt="Comets" class="card-img-top object-fit-contain">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Comets</h5>
                        <p class="card-text">Objects made of ice, dust, and rock that can develop glowing tails when they approach the Sun.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card part-card h-100 bg-black">
                    <div class="part-img ratio ratio-16x9 overflow-hidden">
                        <img src="assert/img/metroid.png" alt="Meteoroids" class="card-img-top object-fit-contain">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Meteoroids</h5>
                        <p class="card-text">Small pieces of rock or metal moving through space.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer bg-black pt-5 pb-3">
    <div class="container">
        <div class="row g-4">

            <!-- Logo + short text -->
            <div class="col-lg-5">
                <a href="dashboard.php" class="footer-brand d-flex align-items-center text-decoration-none mb-3">
                    <img src="assert/img/logo.png" alt="Logo" width="50" height="50"
                         class="rounded-circle object-fit-cover me-2">
                    <span class="fw-bold fs-5">Solar System</span>
                </a>
                <p class="footer-text mb-0">
                    Explore the Sun, planets, moons and more, then test what you
                    learned with a short quiz.
                </p>
            </div>

            <!-- Quick links -->
            <div class="col-6 col-lg-3 offset-lg-1">
                <h6 class="footer-heading text-uppercase mb-3">Quick Links</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="#home" class="footer-link">Home</a></li>
                    <li class="mb-2"><a href="#parts" class="footer-link">Parts</a></li>
                    <li class="mb-2"><a href="login.php" class="footer-link">Login</a></li>
                    <li><a href="signup.php" class="footer-link">Signup</a></li>
                </ul>
            </div>

            <!-- Topics -->
            <div class="col-6 col-lg-3">
                <h6 class="footer-heading text-uppercase mb-3">Explore</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="#parts" class="footer-link">The Sun</a></li>
                    <li class="mb-2"><a href="#parts" class="footer-link">Planets</a></li>
                    <li class="mb-2"><a href="#parts" class="footer-link">Moons</a></li>
                    <li><a href="login.php" class="footer-link">Take the Quiz</a></li>
                </ul>
            </div>

        </div>

        <hr class="footer-line mt-4 mb-3">

        <p class="footer-copy text-center mb-0">
            &copy; <?= date("Y") ?> Solar System Quiz. All rights reserved.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>