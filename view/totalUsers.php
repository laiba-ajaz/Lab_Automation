<?php
include '../controller/totalUser_controller.php';
//Redirect if user not logged in OR not admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Manage Users - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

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

    /* Sidebar */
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

    .user-card {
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

    .dataTables_wrapper .dataTables_filter input {
      border-radius: 20px;
      padding: 5px 15px;
      border: 1px solid #e2e8f0;
    }

    .btn-action {
      padding: 5px 12px;
      font-size: 0.85rem;
      border-radius: 8px;
    }
  </style>
</head>

<body>
  <div class="d-flex">
    <!-- navbar -->

    <nav class="sidebar shadow">

      <h4 class="text-white text-center mb-0"><i class="fas fa-flask-vial me-2"></i>Lab Automation</h4>
      <div class="mt-4">
        <a href="admin_dashboard.php"><i class="bi bi-grid-1x2-fill me-3"></i>Dashboard</a>
        <a class="active" href="totalUsers.php"><i class="bi bi-people-fill me-3"></i>Users</a>
        <a href="report.php"><i class="bi bi-bar-chart-line-fill me-3"></i>Reports</a>
        <a href="testhistory.php"><i class="bi bi-clock-history me-3"></i>History</a>
        <hr class="text-secondary mx-3 my-4 opacity-25">
        <a href="setting.php"><i class="bi bi-gear-fill me-3"></i>Settings</a>
        <a href="javascript:void(0);" onclick="confirmLogout()" class="text-danger">
          <i class="bi bi-box-arrow-right me-3"></i>Logout
        </a>
      </div>
    </nav>

    <div class="main-wrapper flex-grow-1">

      <nav class="topbar d-flex justify-content-between align-items-center px-4 py-3">
        <h5 class="fw-bold mb-0">Manage Users</h5>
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
            <h4 class="fw-bold mb-1">User Management</h4>
            <p class="text-muted small mb-0">Add, edit or remove system users and assign roles.</p>
          </div>
          <span
            class="badge bg-soft-primary text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill">
            <i class="bi bi-shield-check me-1"></i> Admin Access
          </span>
        </div>

        <div class="card shadow-sm user-card p-4">
          <div class="table-responsive">
            <table id="myTable" class="table table-hover align-middle w-100">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email Address</th>
                  <th>Role</th>
                  <th>Registration Date</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if(!empty($users)): ?>
                <?php foreach($users as $user): ?>
                <tr>
                  <td class="text-muted small">#
                    <?= $user['id'] ?>
                  </td>
                  <td class="fw-bold text-dark">
                    <?= htmlspecialchars($user['name']) ?>
                  </td>
                  <td><span class="text-muted">
                      <?= htmlspecialchars($user['email']) ?>
                    </span></td>
                  <td>
                    <?php 
                      $roleClass = $user['role'] == 'admin' ? 'bg-primary' : 'bg-info';
                    ?>
                    <span
                      class="badge <?= $roleClass ?> bg-opacity-10 text-<?= explode('-', $roleClass)[1] ?> border border-<?= explode('-', $roleClass)[1] ?> border-opacity-25 px-3 rounded-pill">
                      <?= ucfirst($user['role']) ?>
                    </span>
                  </td>
                  <td class="small text-muted">
                    <?= date('M d, Y', strtotime($user['created_at'])) ?>
                  </td>
                  <td class="text-end">
                    <button class="btn btn-action btn-outline-primary me-1" data-bs-toggle="modal"
                      data-bs-target="#editUserModal" data-id="<?= $user['id'] ?>"
                      data-name="<?= htmlspecialchars($user['name']) ?>"
                      data-email="<?= htmlspecialchars($user['email']) ?>" data-role="<?= $user['role'] ?>">
                      <i class="bi bi-pencil-square"></i> Edit
                    </button>


                    <button class="btn btn-action btn-outline-danger" data-bs-toggle="modal"
                      data-bs-target="#deleteUserModal" data-id="<?= $user['id'] ?>">
                      <i class="bi bi-trash"></i> Delete
                    </button>
                  </td>
                </tr>
                <?php endforeach; ?>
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
      <!-- update modal -->
      <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title fw-bold">Update User Profile</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="../controller/totalUser_controller.php" method="POST">
              <div class="modal-body p-4">
                <input type="hidden" name="user_id" id="edit_user_id">

                <div class="mb-3">
                  <label class="form-label fw-bold small text-muted">Full Name</label>
                  <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold small text-muted">Email Address</label>
                  <input type="email" name="email" id="edit_email" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold small text-muted">Assign Role</label>
                  <select name="role" id="edit_role" class="form-select">
                    <option value="admin">Administrator</option>
                    <option value="staff">Lab Staff</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="update" class="btn btn-primary px-4">Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- delete modal -->
      <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg">
            <form action="../controller/totalUser_controller.php" method="POST">
              <div class="modal-body text-center p-5">
                <div class="mb-4">
                  <i class="bi bi-exclamation-triangle text-danger" style="font-size: 4rem;"></i>
                </div>
                <h3 class="fw-bold">Confirm Deletion</h3>
                <p class="text-muted">Are you sure you want to delete this user? This action is permanent and cannot be
                  undone.</p>

                <input type="hidden" name="user_id" id="delete_user_id">

                <div class="mt-4">
                  <button type="button" class="btn btn-light px-4 me-2" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" name="delete" class="btn btn-danger px-4 shadow-sm">Yes, Delete User</button>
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
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    $(document).ready(function () {
      $('#myTable').DataTable({
        dom: "<'row mb-3 align-items-center'<'col-md-6'l><'col-md-6 text-end'f>>" +
          "<'row'<'col-12'tr>>" +
          "<'row mt-3 align-items-center'<'col-md-5'i><'col-md-7'p>>",
        language: {
          search: "",
          searchPlaceholder: "Quick Search Users...",
          lengthMenu: "_MENU_ per page"
        },
        pageLength: 10
      });


      // Edit Modal Logic
      $('#editUserModal').on('show.bs.modal', function (event) {
        let button = $(event.relatedTarget);
        let targetId = button.data('id');
        let loggedInAdminId = "<?= $_SESSION['user_id'] ?>";

        $('#edit_user_id').val(targetId);
        $('#edit_name').val(button.data('name'));
        $('#edit_email').val(button.data('email'));
        $('#edit_role').val(button.data('role'));

        if (targetId != loggedInAdminId) {
          // Editing SOMEONE ELSE (Staff)
          $('#edit_name').prop('readonly', true).addClass('bg-light'); // <--- Name Lock
          $('#edit_email').prop('readonly', true).addClass('bg-light'); // Email Lock
          $('#edit_role').prop('disabled', false);
          $('.email-note').text("You can only change this user's role. Name and Email are locked.");
        } else {
          // Editing SELF (Admin)
          $('#edit_name').prop('readonly', false).removeClass('bg-light'); // Name Open
          $('#edit_email').prop('readonly', false).removeClass('bg-light'); // Email Open
          $('#edit_role').prop('disabled', true);
          $('.email-note').text("You can update your own profile details.");
        }
      });



      // Delete Modal data passing
      $('#deleteUserModal').on('show.bs.modal', function (event) {
        let button = $(event.relatedTarget);
        $('#delete_user_id').val(button.data('id'));
      });
    });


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