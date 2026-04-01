<?php
session_start();
include_once '../config/Database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}
// User ID from session
$user_id = $_SESSION['user_id'];

// DB connection
$db = new Database();
$conn = $db->conn;

// Fetch fresh user info from database
$query = $conn->query("SELECT name, email, role FROM users WHERE id = $user_id");

if($query && $query->num_rows > 0){
    $user = $query->fetch_assoc();
    $user_name  = $user['name'];
    $user_email = $user['email'];
    $user_role  = $user['role'];
} else {
    $user_name  = 'User';
    $user_email = 'Not set';
    $user_role  = 'Staff';
}

$success_msg = $error_msg = '';
if(isset($_SESSION['success_msg'])){
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
if(isset($_SESSION['error_msg'])){
    $error_msg = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Profile Settings - LabCore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


    <style>
        :root {
            --sidebar-bg: #0f172a;
            --accent-color: #3b82f6;
            --bg-light: #f8fafc;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Inter', sans-serif;
            color: #334155;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            z-index: 1001;
        }

        .sidebar h4 {
            font-weight: 700;
            padding: 2rem 1rem;
            border-bottom: 1px solid #1e293b;
        }

        .sidebar a {
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1e293b;
            color: #fff;
            border-left: 4px solid var(--accent-color);
        }

        .main-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
        }

        .topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .settings-card {
            border: none;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            background: #e2e8f0;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 2rem;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <nav class="sidebar shadow">

            <h4 class="text-white text-center mb-0"><i class="fas fa-flask-vial me-2"></i>Lab Automation</h4>
            <div class="mt-4">
                <a href="admin_dashboard.php"><i class="bi bi-grid-1x2-fill me-3"></i>Dashboard</a>
                <a href="totalUsers.php"><i class="bi bi-people-fill me-3"></i>Users</a>
                <a href="report.php"><i class="bi bi-bar-chart-line-fill me-3"></i>Reports</a>
                <a href="testhistory.php"><i class="bi bi-clock-history me-3"></i>History</a>
                <hr class="text-secondary mx-3 my-4 opacity-25">
                <a href="settings.php" class="active"><i class="bi bi-gear-fill me-3"></i>Settings</a>
                <a href="javascript:void(0);" onclick="confirmLogout()" class="text-danger">
                    <i class="bi bi-box-arrow-right me-3"></i>Logout
                </a>
            </div>
        </nav>

        <div class="main-wrapper flex-grow-1">
            <nav class="topbar d-flex justify-content-between align-items-center px-4 py-3">
                <h5 class="fw-bold mb-0">Account Settings</h5>
                <div class="d-flex align-items-center bg-white border rounded-pill px-3 py-1 shadow-sm">
                    <i class="bi bi-person-circle text-primary me-2 fs-5"></i>
                    <span class="small fw-semibold">
                        <?= htmlspecialchars($user_name) ?>
                    </span>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <div class="row">
                    <!-- Profile Card -->
                    <div class="col-lg-4 mb-4">
                        <div class="settings-card p-4 text-center">
                            <div class="profile-avatar mx-auto">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <h5 class="fw-bold mb-1">
                                <?= htmlspecialchars($user_name) ?>
                            </h5>
                            <p class="text-muted small mb-3">
                                <?= htmlspecialchars($user_email) ?>
                            </p>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                <?= strtoupper($user_role) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Personal Info Form -->
                    <div class="col-lg-8">
                        <div class="settings-card p-4 mb-4">
                            <h6 class="fw-bold mb-4"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Personal
                                Information</h6>
                            <form action="../controller/settings_controller.php" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($user_id) ?>">
                                        <label class="form-label small fw-bold">Full Name</label>
                                        <input type="text" name="name" class="form-control"
                                            value="<?= htmlspecialchars($user_name) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Email Address</label>
                                        <input type="email" name="email" class="form-control"
                                            value="<?= htmlspecialchars($user_email) ?>" required>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" name="update_profile" class="btn btn-primary px-4">Update
                                            Profile</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Password Change Form -->
                        <div class="settings-card p-4">

                            <h6 class="fw-bold mb-4"><i class="bi bi-shield-lock-fill me-2 text-danger"></i>Change
                                Password</h6>
                            <?php if($success_msg): ?>
                            <div class="alert alert-success">
                                <?= $success_msg ?>
                            </div>
                            <?php endif; ?>

                            <?php if($error_msg): ?>
                            <div class="alert alert-danger">
                                <?= $error_msg ?>
                            </div>
                            <?php endif; ?>
                            <form action="../controller/settings_controller.php" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-12">

                                        <input type="hidden" name="id" value="<?= htmlspecialchars($user_id) ?>">

                                        <label class="form-label small fw-bold">Current Password</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">New Password</label>
                                        <input type="password" name="new_password" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" name="update_password" class="btn btn-dark px-4">Secure
                                            Password</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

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