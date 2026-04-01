<?php
include_once '../controller/testhistory_controller.php';
//redirect if not login 
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Test History - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

  <style>
    :root {
      --sidebar-bg: #0f172a;
      --sidebar-hover: #1e293b;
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
      background: var(--sidebar-hover);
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

    .history-card {
      border: none;
      border-radius: 12px;
      background: #fff;
    }

    .table thead th {
      background-color: #f8fafc;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.025em;
      color: #64748b;
      border-bottom: 2px solid #edf2f7;
    }

    .btn-action {
      padding: 5px 12px;
      font-size: 0.85rem;
      border-radius: 8px;
    }

    .dataTables_wrapper .dataTables_filter input {
      border-radius: 20px;
      padding: 5px 15px;
      border: 1px solid #e2e8f0;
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
        <a class="active" href="testhistory.php"><i class="bi bi-clock-history me-3"></i>History</a>
        <hr class="text-secondary mx-3 my-4 opacity-25">
        <a href="setting.php"><i class="bi bi-gear-fill me-3"></i>Settings</a>
        <a href="javascript:void(0);" onclick="confirmLogout()" class="text-danger">
          <i class="bi bi-box-arrow-right me-3"></i>Logout
        </a>
      </div>
    </nav>

    <div class="main-wrapper flex-grow-1">

      <nav class="topbar d-flex justify-content-between align-items-center px-4 py-3">
        <h5 class="fw-bold mb-0">Test History</h5>
        <div class="d-flex align-items-center bg-white border rounded-pill px-3 py-1 shadow-sm">
          <i class="bi bi-person-circle text-primary me-2 fs-5"></i>
          <span class="small fw-semibold">
            <?= htmlspecialchars($_SESSION['username']) ?>
          </span>
        </div>
      </nav>

      <div class="container-fluid p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h4 class="fw-bold mb-1">Testing Records</h4>
            <p class="text-muted small mb-0">Detailed logs of all laboratory tests performed.</p>
          </div>
          <span class="badge bg-soft-secondary text-dark border px-3 py-2 rounded-pill">
            <i class="bi bi-database-check me-1"></i> System Archives
          </span>
        </div>

        <div class="card shadow-sm history-card p-4">
          <div class="table-responsive">
            <table id="testHistoryTable" class="table table-hover align-middle w-100">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Product Code</th>
                  <th>Product Name</th>
                  <th>Testing Type</th>
                  <th>Status</th>
                  <th>Performed By</th>
                  <!-- only show the action button to admin -->
                  <?php if($_SESSION['role'] == 'admin'): ?>
                  <th class="text-end">Actions</th>
                  <?php endif; ?>
                </tr>
              </thead>
              <tbody>
                <!-- fetch the test records -->
                <?php if($history && $history->num_rows > 0): while($row = $history->fetch_assoc()): ?>
                <tr>
                  <td class="text-muted small">#
                    <?= $row['testing_id'] ?>
                  </td>
                  <td class="fw-medium">
                    <?= htmlspecialchars($row['product_code']) ?>
                  </td>
                  <td class="fw-bold text-dark">
                    <?= htmlspecialchars($row['product_name']) ?>
                  </td>
                  <td><span class="text-muted small">
                      <?= htmlspecialchars($row['testing_type']) ?>
                    </span></td>
                  <td>
                    <?php 
                      $status = strtolower($row['status']);
                      $badgeClass = 'bg-warning text-dark';
                      if($status == 'completed') $badgeClass = 'bg-success text-white';
                      elseif($status == 'failed') $badgeClass = 'bg-danger text-white';
                    ?>
                    <span class="badge <?= $badgeClass ?> bg-opacity-75 px-3 py-2 rounded-pill"
                      style="font-size: 0.7rem;">
                      <?= strtoupper($row['status']) ?>
                    </span>
                  </td>
                  <td>
                    <div class="d-flex align-items-center small">
                      <i class="bi bi-person-badge me-2 text-primary"></i>
                      <?= htmlspecialchars($row['tester_name']) ?>
                    </div>
                  </td>
                  <?php if($_SESSION['role'] == 'admin'): ?>
                  <td class="text-end">
                    <button class="btn btn-action btn-outline-primary me-1" data-bs-toggle="modal"
                      data-bs-target="#editModal" data-id="<?= $row['testing_id'] ?>"
                      data-productcode="<?= htmlspecialchars($row['product_code']) ?>"
                      data-product="<?= htmlspecialchars($row['product_name']) ?>"
                      data-testingtype="<?= htmlspecialchars($row['testing_type']) ?>"
                      data-status="<?= htmlspecialchars($row['status']) ?>"
                      data-staffname="<?= htmlspecialchars($row['tester_name']) ?>">
                      <i class="bi bi-pencil"></i>
                    </button>

                    <button class="btn btn-action btn-outline-danger" data-bs-toggle="modal"
                      data-bs-target="#deleteModal" data-id="<?= $row['testing_id'] ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                  <?php endif; ?>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                  <td colspan="7" class="text-center py-5 text-muted">No records found</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="mt-4">
          <a href="admin_dashboard.php" class="btn btn-link text-decoration-none text-muted p-0">
            <i class="bi bi-arrow-left me-2"></i>Return to Dashboard
          </a>
        </div>
      </div>

      <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg">
            <form action="../controller/testhistory_controller.php" method="POST">
              <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold">Update Test Record</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body p-4">
                <input type="hidden" id="editTestingId" name="testing_id">

                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted">Product Code</label>
                    <input type="text" id="editProductCode" name="product_code" class="form-control" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted">Status</label>
                    <select id="editStatus" name="status" class="form-select">
                      <option value="Pending">Pending</option>
                      <option value="Failed">Failed</option>
                      <option value="Completed">Completed</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-bold text-muted">Product Name</label>
                    <input type="text" id="editProduct" name="product_name" class="form-control" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-bold text-muted">Testing Type</label>
                    <input type="text" id="edittestingtype" name="testing_type" class="form-control" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-bold text-muted">Staff Name</label>
                    <input type="text" id="editStaffname" name="staff_name" class="form-control" required>
                  </div>
                </div>
              </div>
              <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="update" class="btn btn-primary px-4">Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- dlt modal -->
      <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <form action="../controller/testhistory_controller.php" method="POST">
              <div class="modal-body text-center p-5">
                <i class="bi bi-exclamation-circle text-danger display-1 mb-4"></i>
                <h3 class="fw-bold">Are you sure?</h3>
                <p class="text-muted">Do you really want to delete this test record? This action cannot be undone.</p>
                <input type="hidden" id="deleteTestingId" name="testing_id">

                <div class="mt-4">
                  <button type="button" class="btn btn-light px-4 me-2" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" name="delete" class="btn btn-danger px-4">Delete Now</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const editModal = document.getElementById('editModal');
      editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('editTestingId').value = button.getAttribute('data-id');
        document.getElementById('editProductCode').value = button.getAttribute('data-productcode');
        document.getElementById('editProduct').value = button.getAttribute('data-product');
        document.getElementById('edittestingtype').value = button.getAttribute('data-testingtype');
        document.getElementById('editStatus').value = button.getAttribute('data-status');
        document.getElementById('editStaffname').value = button.getAttribute('data-staffname');
      });

      $('#testHistoryTable').DataTable({
        pageLength: 10,
        dom: "<'row mb-3 align-items-center'<'col-md-6'l><'col-md-6 text-end'f>>" +
          "<'row'<'col-12'tr>>" +
          "<'row mt-3 align-items-center'<'col-md-5'i><'col-md-7'p>>",
        language: {
          search: "",
          searchPlaceholder: "Search History...",
          lengthMenu: "_MENU_ entries"
        }
      });
    });

    // delete modal logic
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;
      const testingId = button.getAttribute('data-id');
      document.getElementById('deleteTestingId').value = testingId;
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