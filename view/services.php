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
  <title>Lab Automation</title>

  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    background-color: #f4f7f6;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .navbar {
    height: 70px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  }

  .header {
    text-align: center;
    padding: 32px;
    margin-top: 36px;
  }

  .header h1 {
    font-family: 'Poppins', sans-serif;
    font-weight: bold;
    font-size: 45px;
    text-align: center;
  }

  .services-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    padding: 3rem 2rem;
    max-width: 1200px;
    margin: auto;
  }

  .service-card {
    background: #ffffff;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease-in-out;
  }

  .service-card:hover {
    transform: translateY(-5px);
  }

  .service-card h2 {
    font-size: 1.5rem;
    color: #2d3e50;
    margin-bottom: 1rem;
  }

  .service-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 1rem;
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

  <div class="header">
    <h1>Our Services </h1>
  </div>

  <!-- servive section -->
  <section class="services-container">

    <div class="service-card">
      <img src="../images/service 01.jpg" alt="Product Testing Management" />
      <h2>1. Product Testing Management</h2>
      <p>"Digital system to manage and record testing processes of electrical products efficiently."</p>
    </div>

    <div class="service-card">
      <img src="../images/service 02.jpg" alt="Testing Records Management">
      <h2>2. Testing Records Management</h2>
      <p>"Secure storage and management of all testing data, results, and remarks in a centralized database."</p>
    </div>

    <div class="service-card">
      <img src="../images/service 03.jpg" alt="Advanced Search & Tracking">
      <h2>3. Advanced Search & Tracking</h2>
      <p>"Quick access to testing details using Product ID and Testing ID with smart filtering options."</p>
    </div>

    <div class="service-card">
      <img src="../images/service 04.jpg" alt="Automated ID Generation">
      <h2>4. Automated ID Generation</h2>
      <p>"Automatic generation of unique Product IDs and Testing IDs for accurate identification and tracking."</p>
    </div>

    <div class="service-card">
      <img src="../images/service 05.jpg" alt="Testing Status Monitoring">
      <h2>5. Testing Status Monitoring</h2>
      <p>"Real-time tracking of testing status including Pending, Passed, and Failed tests."</p>
    </div>

    <div class="service-card">
      <img src="../images/service 06.jpg" alt="Detailed Remarks & Reporting">
      <h2>6. Detailed Remarks & Reporting</h2>
      <p>"Facility to add detailed testing remarks, output observations, and test results for quality assurance."</p>
    </div>

    <div class="service-card">
      <img src="../images/service 07.jpg" alt="Role-Based Access Control">
      <h2>7. Role-Based Access Control</h2>
      <p>"Secure access system with separate roles for Admin and Staff to ensure data protection and responsibility."
      </p>
    </div>

    <div class="service-card">
      <img src="../images/service 08.jpg" alt="Digital Reporting System">
      <h2>8. Digital Reporting System</h2>
      <p>"Automated generation of testing reports for management review and decision-making."</p>
    </div>

    <div class="service-card">
      <img src="../images/service 09.jpg" alt="Re-Testing & Re-Manufacturing Support">
      <h2>9. Re-Testing & Re-Manufacturing Support</h2>
      <p>"Management of failed product testing and re-testing workflows for quality improvement."</p>
    </div>
  </section>
  <br>
  <br>
  <br>




  <footer class="text-white pt-5 pb-4 mt-5" style="background-color: #0a2351;">
    <div class="container text-center text-md-start">
      <div class="row text-center text-md-start">

        <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-info">Lab Automation</h5>
          <p class="small" style="line-height: 1.8; color: #cbd5e0;">
            “Our laboratory provides high-quality diagnostic services using advanced technology and expert staff. Our
            goal is to deliver accurate and timely reports.”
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

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    //  logout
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