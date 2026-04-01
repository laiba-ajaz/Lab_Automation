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
    <title>Terms & Conditions | Lab Automation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-dark: #0a2351;
            --accent-info: #0dcaf0;
        }

        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
            color: #333;
        }

        /* Navbar matching */
        .navbar {
            background-color: var(--primary-dark);
        }

        /* Legal Header */
        .legal-header {
            background: linear-gradient(135deg, #0a2351 0%, #1a3a7a 100%);
            color: white;
            padding: 80px 0 40px;
        }

        /* Terms Styling */
        .terms-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-top: -50px;
            padding: 40px;
            margin-bottom: 50px;
        }

        .rule-number {
            background: var(--accent-info);
            color: var(--primary-dark);
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
            margin-right: 15px;
        }

        .terms-section {
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }

        .terms-section h5 {
            color: var(--primary-dark);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 1.1rem;
        }

        .alert-legal {
            background-color: #e7f1ff;
            border-left: 5px solid var(--primary-dark);
            color: #084298;
            padding: 15px;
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

    <header class="legal-header text-center">
        <div class="container">
            <h1 class="fw-bold">TERMS OF SERVICE</h1>
            <p class="mb-0">Legal Agreement & Operational Rules</p>
        </div>
    </header>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="terms-container">
                    <div class="alert alert-legal mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        Please read these terms carefully. By using our <strong>Lab Automation System</strong>, you
                        agree to comply with the rules outlined below.
                    </div>

                    <div class="terms-section">
                        <h5><span class="rule-number">01</span> User Eligibility</h5>
                        <p>Users must be authorized medical staff or registered patients. Any unauthorized attempt to
                            access lab records will result in immediate legal action under the Electronic Crimes Act.
                        </p>
                    </div>

                    <div class="terms-section">
                        <h5><span class="rule-number">02</span> Lab Testing & Reports</h5>
                        <p>Reports generated are based on provided samples. The system is a facilitator; clinical
                            correlation by a qualified doctor is always required. We do not provide medical advice, only
                            diagnostic data.</p>
                    </div>

                    <div class="terms-section">
                        <h5><span class="rule-number">03</span> Payment Obligations</h5>
                        <p>All laboratory tests must be paid for in advance. If a payment is disputed or failed, the Lab
                            Automation System reserves the right to withhold electronic report access.</p>
                    </div>

                    <div class="terms-section">
                        <h5><span class="rule-number">04</span> Account Security</h5>
                        <p>Staff members are strictly prohibited from sharing their login credentials. Any activity
                            performed via your account is your legal responsibility.</p>
                    </div>

                    <div class="terms-section">
                        <h5><span class="rule-number">05</span> Modifications</h5>
                        <p>Lab Automation System reserves the right to update these terms at any time. Continued use of
                            the portal after changes implies acceptance of the new terms.</p>
                    </div>

                    <div class="text-center mt-5">
                        <p class="small text-muted">For more information, contact our legal department at <span
                                class="text-info">legal@labautomation.com</span></p>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>