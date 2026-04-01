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
  <title>Lab automation - PRIVACY POLICE</title>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<style>
  body {
    background-color: #f4f7f6;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }


  .navbar {
    height: 70px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  }

  .container1 {
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
  }

  h1 {
    text-align: center;
    font-size: 2.2rem;
    margin-bottom: 20px;
    color: black;

  }

  h2 {
    margin-top: 30px;
    color: black;
    font-size: 1.4rem;
    border-left: 4px solid #0a2351;
    padding-left: 10px;
  }

  p {
    margin-bottom: 15px;
  }

  .list ul {
    padding-left: 20px;
    margin-bottom: 15px;
  }

  li {
    margin-bottom: 8px;
  }

  .contact {
    background: #0a2351;
    padding: 15px;
    border-radius: 8px;
    margin-top: 20px;
    border: 1px solid #0a2351;
  }

  @media (max-width: 600px) {
    .container {
      padding: 20px;
    }

    h1 {
      font-size: 1.8rem;
    }
  }
</style>

<body>

  <!-- navbar -->

  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0a2351;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="staff_home.php"><i class="fas fa-flask-vial me-2"></i>Lab Automation</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link active" href="staff_home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="my_test.php">My Tests</a></li>
          <li class="nav-item"><a class="nav-link active" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link active" href="#">Reports</a></li>
          <li class="nav-item"><a class="nav-link active" href="profile.php">Profile</a></li>
          <li class="nav-item ms-lg-3">
            <a class="nav-link btn btn-danger btn-sm text-white px-3" href="../controller/logout_controller.php"
              style="border-radius: 20px;">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- privacy and policy section -->

  <div class="container1">
    <h1>Privacy Policy – Lab Autoumation</h1>

    <p>We are committed to protecting the privacy and security of user data. This Privacy Policy explains how
      information is collected, used, and protected within the system.</p>

    <h2>1. Information We Collect</h2>
    <ul class="list">
      <li>User name, role, and login details</li>
      <li>Product information and product IDs</li>
      <li>Testing records and testing IDs</li>
      <li>Testing results and remarks</li>
      <li>System usage data</li>
    </ul>

    <h2>2. How We Use Your Information</h2>
    <ul class="list">
      <li>Manage product testing processes</li>
      <li>Maintain digital testing records</li>
      <li>Track testing status (Pass / Fail / Pending)</li>
      <li>Generate system reports</li>
      <li>Support quality assurance operations</li>
    </ul>

    <h2>3. Data Securityn</h2>
    <ul class="list">
      <li>Secure login authentication</li>
      <li>Role-based system access</li>
      <li>Restricted data modification rights</li>
      <li>Protection against unauthorized access</li>
    </ul>

    <h2>4. Role-Based Access Control</h2>
    <ul class="list">
      <li>Separate access levels for Admin and Staff</li>
      <li>Limited permissions for staff users</li>
      <li>Full system control for admin users</li>
    </ul>

    <h2>5. Data Accuracy</h2>
    <ul class="list">
      <li>Centralized database management</li>
      <li>Digital record verification</li>
      <li>Error reduction through automation</li>
    </ul>

    <h2>6. Data Usage Limitations</h2>
    <ul class="list">
      <li>Data used only for internal system operations</li>
      <li>No unauthorized data sharing</li>
      <li>No external data distribution</li>
    </ul>

    <h2>7. User Responsibility</h2>
    <ul class="list">
      <li>Keep login credentials confidential</li>
      <li>Prevent unauthorized system access</li>
      <li>Report suspicious activities</li>
    </ul>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>