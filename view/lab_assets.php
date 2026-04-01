<?php

session_start();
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
    <title>Lab Assets - Lab Automation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


    <style>
        :root {
            --primary-color: #0a2351;
            --accent-color: #0d47a1;
        }

        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background-color: var(--primary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .page-header {
            background: linear-gradient(rgba(10, 35, 81, 0.9), rgba(10, 35, 81, 0.9)), url('../images/slider img01.jpg');
            background-size: cover;
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }

        .asset-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
        }

        .status-badge {
            border-radius: 20px;
            padding: 5px 15px;
            font-size: 0.8rem;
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


    <div class="page-header text-center">
        <div class="container">
            <h2 class="fw-bold">Laboratory Assets & Equipment</h2>
            <p class="lead">Real-time availability of testing tools and machinery</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-12">
                <div class="card asset-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold text-dark"><i class="fas fa-tools me-2 text-primary"></i>Equipment List</h4>
                        <span class="text-muted small">Showing all calibrated devices</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Asset ID</th>
                                    <th>Equipment Name</th>
                                    <th>Category</th>
                                    <th>Current Status</th>
                                    <th>Last Calibration</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>#SB-001</strong></td>
                                    <td>High Voltage Test Bench</td>
                                    <td>Heavy Machinery</td>
                                    <td><span class="badge bg-success status-badge">Available</span></td>
                                    <td>10 Jan 2026</td>
                                    <td><button class="btn btn-sm btn-outline-primary rounded-pill">Use Now</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>#CB-042</strong></td>
                                    <td>Precision Capacitance Bridge</td>
                                    <td>Measurement</td>
                                    <td><span class="badge bg-warning text-dark status-badge">Occupied</span></td>
                                    <td>25 Dec 2025</td>
                                    <td><button class="btn btn-sm btn-outline-secondary rounded-pill" disabled>In
                                            Use</button></td>
                                </tr>
                                <tr>
                                    <td><strong>#TC-015</strong></td>
                                    <td>Thermal Aging Chamber</td>
                                    <td>Environmental</td>
                                    <td><span class="badge bg-success status-badge">Available</span></td>
                                    <td>05 Jan 2026</td>
                                    <td><button class="btn btn-sm btn-outline-primary rounded-pill">Use Now</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>#SC-009</strong></td>
                                    <td>Short Circuit Simulation Unit</td>
                                    <td>Safety Testing</td>
                                    <td><span class="badge bg-danger status-badge">Maintenance</span></td>
                                    <td>-</td>
                                    <td><button class="btn btn-sm btn-outline-secondary rounded-pill"
                                            disabled>Offline</button></td>
                                </tr>
                            </tbody>
                        </table>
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
                    <p><a href="privacy.php" class="text-white text-decoration-none small hover-link">Privacy Policy</a></p>
                    <p><a href="terms.php" class="text-white text-decoration-none small hover-link">Terms & Conditions</a></p>
                    <p><a href="support.php" class="text-white text-decoration-none small hover-link">Support Center</a></p>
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
        // logout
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