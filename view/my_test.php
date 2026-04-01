<?php
session_start();
// Check if user is logged in
 if(!isset( $_SESSION['user_id']) ){
      header("Location: index.php");
    exit;
 }
include_once '../model/product_test.php';

$productTest = new ProductTest();
$results = $productTest->getUserTests($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Tests - Lab Automation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<style>
    .navbar {
        height: 70px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .logout-btn {
        background-color: #dc3545;
        color: #fff !important;
        padding: 6px 18px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .logout-btn:hover {
        background-color: #b02a37;
        color: #fff !important;
        transform: translateY(-1px);
    }
</style>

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
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>My Test Records (Logged in as:
                <?= $_SESSION['username'] ?? 'User'; ?>)
            </h3>
            <a href="product_test.php" class="btn btn-primary">Add New Test</a>
        </div>

        <div class="table-responsive bg-white p-3 shadow-sm rounded">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Testing ID</th>
                        <th>Product Name</th>
                        <th>Testing Type</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($results && $results->num_rows > 0): ?>
                    <?php while($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?= $row['testing_id']; ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['product_name']); ?>
                        </td>
                        <td>
                            <?= $row['testing_type']; ?>
                        </td>
                        <td>
                            <?= $row['testing_date']; ?>
                        </td>
                        <td><span class="badge bg-info">
                                <?= $row['status']; ?>
                            </span></td>
                        <td class="d-flex gap-1">
                            <!-- Edit Status (Modal Button) -->
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal"
                                data-id="<?= $row['id']; ?>" data-status="<?= $row['status']; ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            <!-- Delete -->
                            <a href="../controller/producttest_controller.php?delete_id=<?= $row['testing_id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this test?')">
                                <i class="fas fa-trash"></i>Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No records found for your ID.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>


            <!-- Update Status Modal -->
            <div class="modal fade" id="statusModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <form method="POST" action="../controller/producttest_controller.php">

                            <div class="modal-header">
                                <h5 class="modal-title">Update Test Status</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <input type="hidden" name="id" id="modalId">

                                <div class="mb-3">
                                    <label>Status</label>
                                    <select name="status" id="modalStatus" class="form-control" required>
                                        <option value="Pending">Pending</option>
                                        <option value="Completed">Completed</option>
                                        <option value="Failed">Failed</option>
                                    </select>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="submit" name="update_status" class="btn btn-primary">
                                    Update
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                            </div>

                        </form>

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


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        //  status modal
        const statusModal = document.getElementById('statusModal');

        statusModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const status = button.getAttribute('data-status');

            document.getElementById('modalId').value = id;
            document.getElementById('modalStatus').value = status;
        });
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