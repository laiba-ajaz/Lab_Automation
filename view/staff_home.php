<?php
session_start();
   // Check if user is logged in
 if(!isset( $_SESSION['user_id']) ){
      header("Location: index.php");
    exit;
 }
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Home - Lab Automation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-color: #0d47a1;
            --accent-color: #f8f9fa;
        }

        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }


        .navbar {
            height: 70px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .carousel-item {
            height: 650px;
            background: #000;
        }

        .carousel-item img {
            height: 100%;
            object-fit: cover;
            opacity: 0.7;
            transition: transform 5s ease;
        }


        .carousel-item.active img {
            transform: scale(1.1);
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .carousel-caption {
            z-index: 2;
            bottom: 25%;
        }

        .animate-text {
            animation: fadeInUp 1s both;
            font-weight: 800;
            font-size: 3.5rem;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
        }

        .animate-text-delay {
            animation: fadeInUp 1s both 0.3s;
            font-size: 1.2rem;
        }

        .animate-text-btn {
            animation: fadeInUp 1s both 0.6s;
            border-radius: 30px;
            padding: 12px 30px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        .about-section {
            padding: 80px 0;
            background-color: #f8f9fa;
        }

        .about-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #0d47a1;
        }

        .icon-box {
            font-size: 50px;
            color: #0d47a1;
            margin-bottom: 20px;
        }

        h2 {
            color: black;
            font-weight: 700;
        }

        .feature-icon {
            font-size: 1.5rem;
            color: #28a745;
            margin-right: 10px;
        }


        .card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            background: #fff;
            overflow: hidden;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
        }

        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(45deg, var(--primary-color), #0d47a1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title {
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 30px;
            font-weight: 700;
            color: #333;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
        }

        .btn-custom {
            border-radius: 20px;
            padding: 8px 25px;
            font-weight: 600;
            background: #0d47a1;
        }

        .hover-link:hover {
            color: #0d47a1 !important;
            padding-left: 5px;
            transition: 0.3s;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0a2351;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="staff_home.php"><i class="fas fa-flask-vial me-2"></i>Lab
                Automation</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="staff_home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_test.php">My Tests</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>

                    <li class="nav-item"><a class="nav-link" href="lab_assets.php">Lab Assets</a></li>

                    <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link btn btn-danger btn-sm text-white px-3" style="border-radius: 20px;"
                            href="javascript:void(0);" onclick="confirmLogout()" class="text-danger">
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- carousel -->
    <div id="slider" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#slider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#slider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#slider" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="5000">
                <div class="overlay"></div>
                <img src="../images/slider img01.jpg" class="d-block w-100" alt="Lab 1">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="animate-text">Precision Product Testing</h1>
                    <p class="animate-text-delay">Automating testing for switch gears, fuses, capacitors, and resistors.
                    </p>

                </div>
            </div>

            <div class="carousel-item" data-bs-interval="5000">
                <div class="overlay"></div>
                <img src="../images/slider img02.jpg" class="d-block w-100" alt="Lab 2">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="animate-text">Unique Tracking & ID System</h1>
                    <p class="animate-text-delay">Automated 12-digit Test ID generation for seamless product tracking.
                    </p>

                </div>
            </div>

            <div class="carousel-item" data-bs-interval="5000">
                <div class="overlay"></div>
                <img src="../images/slider img03.jpg" class="d-block w-100" alt="Lab 3">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="animate-text">Detailed Status & Remarks</h1>
                    <p class="animate-text-delay">Capturing real-time testing results and detailed quality remarks.ccess
                        your digital reports anytime, anywhere.</p>

                </div>
            </div>
        </div>
        <!-- carousel button -->
        <button class="carousel-control-prev" type="button" data-bs-target="#slider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#slider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- about section -->
    <section class="about-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="about-card text-center">
                        <div class="icon-box">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <h2 class="mb-4">About Our Testing System</h2>

                        <p class="lead text-dark mb-5">
                            Our system is designed to manage and monitor the testing process of electrical products in a
                            digital and automated way. It helps in maintaining accurate testing records, tracking
                            product status, and ensuring quality assurance before products are released into the market.
                            The system reduces manual work, errors, and time consumption while improving efficiency and
                            reliability.
                        </p>

                        <div class="row text-start mt-4">
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-check-circle feature-icon"></i> <strong>Accurate Records</strong>
                            </div>
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-bolt feature-icon"></i> <strong>Efficiency</strong>
                            </div>
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-shield-alt feature-icon"></i> <strong>Reliability</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-5">
        <h3 class="text-center section-title">Staff Services</h3>

        <div class="row g-4 text-center mb-5">
            <!-- cards -->
            <div class="col-md-3">
                <div class="card p-4 shadow-sm border-0">
                    <div class="card-icon"><i class="fas fa-plus-circle"></i></div>
                    <h5 class="fw-bold">Add Test / Sample</h5>
                    <p class="text-muted small">Enter new test sample into system</p>
                    <div class="mt-auto">
                        <a href="../view/product_test.php" class="btn btn-primary btn-custom w-100">Open</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-4 shadow-sm border-0">
                    <div class="card-icon"><i class="fas fa-list-check"></i></div>
                    <h5 class="fw-bold">My Tests</h5>
                    <p class="text-muted small">View assigned tests</p>
                    <div class="mt-auto">
                        <a href="../view/my_test.php" class="btn btn-primary btn-custom w-100">Open</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-4 shadow-sm border-0">
                    <div class="card-icon"><i class="fas fa-spinner"></i></div>
                    <h5 class="fw-bold">Update Status</h5>
                    <p class="text-muted small">Change test status</p>
                    <div class="mt-auto">
                        <a href="my_test.php" class="btn btn-primary btn-custom w-100">Open</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 shadow-sm border-0">
                    <div class="card-icon"><i class="fas fa-microscope"></i></div>
                    <h5 class="fw-bold">Lab Assets</h5>
                    <p class="text-muted small">Check equipment availability</p>
                    <div class="mt-auto">
                        <a href="lab_assets.php" class="btn btn-primary btn-custom w-100">View</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- footer -->
    <footer class="text-white pt-5 pb-4 mt-5" style="background-color: #0a2351;">
        <div class="container text-center text-md-start">
            <div class="row text-center text-md-start">

                <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold text-info">Lab Automation</h5>
                    <p class="small" style="line-height: 1.8; color: #cbd5e0;">
                        “Our laboratory provides high-quality diagnostic services using advanced technology and expert
                        staff. Our goal is to deliver accurate and timely reports.”
                    </p>
                </div>

                <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold text-info">Quick Links</h5>
                    <p><a href="privacy.php" class="text-white text-decoration-none small hover-link">Privacy Policy</a>
                    </p>
                    <p><a href="terms.php" class="text-white text-decoration-none small hover-link">Terms &
                            Conditions</a></p>
                    <p><a href="support.php" class="text-white text-decoration-none small hover-link">Support Center</a>
                    </p>
                </div>

                <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold text-info">Contact</h5>
                    <p class="small"><i class="fas fa-home me-2"></i> Karachi, Pakistan</p>
                    <p class="small"><i class="fas fa-envelope me-2"></i> info@labautomation.com</p>
                    <p class="small"><i class="fas fa-phone me-2"></i> 12345678910</p>
                </div>

            </div>

            <hr class="mb-4" style="background-color: #ffffff22;">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="small mb-0">
                        © 2026 All rights reserved by:
                        <a href="#" style="text-decoration: none;">
                            <strong class="text-info">Lab Automation System</strong>
                        </a>
                    </p>
                </div>
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out of the system!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d47a1',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Logout!',
                cancelButtonText: 'No, Stay here'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "../controller/logout_controller.php";
                }
            })
        }
    </script>
</body>

</html>