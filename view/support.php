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
    <title>Support Center | Lab Automation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --navy: #0a2351;
            --sky: #0dcaf0;
        }

        body {
            background-color: #f8f9fa;
        }

        .support-hero {
            background-color: var(--navy);
            color: white;
            padding: 60px 0;
            border-bottom: 5px solid var(--sky);
        }

        .contact-card {
            border: none;
            transition: transform 0.3s;
            border-radius: 15px;
        }

        .contact-card:hover {
            transform: translateY(-10px);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: #e7f1ff;
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 15px;
            font-size: 1.5rem;
        }

        .btn-submit {
            background-color: var(--navy);
            color: white;
            border-radius: 25px;
            padding: 10px 30px;
        }

        .btn-submit:hover {
            background-color: #1a3a7a;
            color: white;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #172f5c;">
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

    <div class="support-hero text-center">
        <div class="container">
            <h1 class="fw-bold">How can we <span class="text-info">help you?</span></h1>
            <p class="lead">Search our help database or contact us directly.</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row text-center mb-5">
            <div class="col-md-4">
                <div class="card contact-card p-4 shadow-sm">
                    <div class="icon-box"><i class="fas fa-phone-alt"></i></div>
                    <h5>Call Us</h5>
                    <p class="text-muted">Available 24/7 for emergencies</p>
                    <h6 class="text-info">+92 123 45678910</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card contact-card p-4 shadow-sm">
                    <div class="icon-box"><i class="fas fa-envelope"></i></div>
                    <h5>Email Support</h5>
                    <p class="text-muted">Response within 2 hours</p>
                    <h6 class="text-info">support@labautomation.com</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card contact-card p-4 shadow-sm">
                    <div class="icon-box"><i class="fas fa-map-marker-alt"></i></div>
                    <h5>Visit Lab</h5>
                    <p class="text-muted">Main Branch, Karachi</p>
                    <h6 class="text-info">Get Directions</h6>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="card p-4 shadow-sm border-0">
                    <h4 class="fw-bold mb-4">Send us a Message</h4>
                    <form action="send_support.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" placeholder="Your Name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" placeholder="Email Address">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Issue Category</label>
                                <select class="form-select">
                                    <option>Report Not Found</option>
                                    <option>Login Issue</option>
                                    <option>Sample Collection Inquiry</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="4"
                                    placeholder="Describe your problem..."></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-submit">Submit Request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <h4 class="fw-bold mb-4">Common Questions</h4>
                <div class="accordion shadow-sm" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq1">
                                How to download my report?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small">
                                Go to 'My Tests', click on the completed test, and press the 'Download PDF' button.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq2">
                                What are the lab timings?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small">
                                Our physical lab is open from 8:00 AM to 10:00 PM, but the online portal is 24/7.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>