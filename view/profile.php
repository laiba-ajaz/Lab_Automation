<?php 
include_once '../controller/profile_controller.php'; 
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
    <title>User Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .navbar {
            height: 70px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-container {
            max-width: 600px;
            margin: 80px auto;
        }

        h3 {
            text-align: center;
            font-size: 50px;

        }

        .info-label {
            color: #0d47a1;
            font-weight: 500;
        }

        .info-value {
            font-weight: 600;
            color: black;
        }
    </style>
</head>

<body class="bg-light">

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

    <div class="container profile-container">
        <h3>My Profile</h3>

        <div class="card shadow-lg border-0">


            <div class="card-body p-4">
                <div class="row mb-3 border-bottom pb-2">
                    <div class="col-sm-4 info-label">Full Name</div>
                    <div class="col-sm-8 info-value">
                        <?= htmlspecialchars($fullName); ?>
                    </div>
                </div>
                <div class="row mb-3 border-bottom pb-2">
                    <div class="col-sm-4 info-label">Email Address</div>
                    <div class="col-sm-8 info-value">
                        <?= htmlspecialchars($email); ?>
                    </div>
                </div>
                <div class="row mb-3 border-bottom pb-2">
                    <div class="col-sm-4 info-label">User ID</div>
                    <div class="col-sm-8 info-value">
                        <?= htmlspecialchars($userID); ?>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 info-label">Role</div>
                    <div class="col-sm-8">
                        <span class="badge bg-success text-uppercase">
                            <?= htmlspecialchars($role); ?>
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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