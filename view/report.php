<?php
session_start();
include_once '../model/report.php';

 // Check if user is logged in
 if(!isset( $_SESSION['user_id']) ){
      header("Location: index.php");
    exit;
 }

$report = new report();
$generate_report = null;
//generate report
if(isset($_POST['report'])){
    $starting_date = $_POST['start_date'];
    $ending_date   = $_POST['end_date'];
    $generate_report = $report->generate_report($starting_date , $ending_date);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports - Lab Automation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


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

    .report-card {
      border: none;
      border-radius: 12px;
      background: #fff;
    }

    .form-label {
      font-size: 0.85rem;
      font-weight: 600;
      color: #64748b;
    }

    .table thead th {
      background-color: #f8fafc;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.025em;
      color: #64748b;
      border-bottom: 2px solid #edf2f7;
    }

    .export-box {
      background: #f1f5f9;
      padding: 15px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: space-between;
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
        <a class="active" href="report.php"><i class="bi bi-bar-chart-line-fill me-3"></i>Reports</a>
        <a href="testhistory.php"><i class="bi bi-clock-history me-3"></i>History</a>
        <hr class="text-secondary mx-3 my-4 opacity-25">
        <a href="#"><i class="bi bi-gear-fill me-3"></i>Settings</a>
        <a href="javascript:void(0);" onclick="confirmLogout()" class="text-danger">
          <i class="bi bi-box-arrow-right me-3"></i>Logout
        </a>
      </div>
    </nav>

    <div class="main-wrapper flex-grow-1">
      <nav class="topbar d-flex justify-content-between align-items-center px-4 py-3">
        <h5 class="fw-bold mb-0 text-dark">System Reports</h5>
        <div class="d-flex align-items-center bg-white border rounded-pill px-3 py-1 shadow-sm">
          <i class="bi bi-person-circle text-primary me-2 fs-5"></i>
          <span class="small fw-semibold">
            <?= htmlspecialchars($_SESSION['username']) ?>
          </span>
        </div>
      </nav>

      <div class="container-fluid p-4">

        <div class="card shadow-sm report-card p-4 mb-4">
          <div class="d-flex align-items-center mb-4">
            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
              <i class="bi bi-filter-left text-primary fs-4"></i>
            </div>
            <h5 class="fw-bold mb-0">Generate Data Report</h5>
          </div>

          <form method="POST">
            <div class="row g-4 align-items-end">
              <div class="col-md-4">
                <label class="form-label"><i class="bi bi-calendar-event me-2"></i>Starting Date</label>
                <input type="date" name="start_date" class="form-control" value="<?= $_POST['start_date'] ?? '' ?>"
                  required>
              </div>
              <div class="col-md-4">
                <label class="form-label"><i class="bi bi-calendar-check me-2"></i>Ending Date</label>
                <input type="date" name="end_date" class="form-control" value="<?= $_POST['end_date'] ?? '' ?>"
                  required>
              </div>
              <div class="col-md-4">
                <button type="submit" name="report" class="btn btn-primary w-100 py-2 fw-bold">
                  <i class="bi bi-search me-2"></i>Fetch Records
                </button>
              </div>
            </div>
          </form>
        </div>

        <?php if(isset($generate_report) && $generate_report && mysqli_num_rows($generate_report) > 0): ?>
        <div class="card shadow-sm report-card overflow-hidden">
          <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0"><i class="bi bi-table me-2"></i>Report Results</h6>
            <span class="badge bg-soft-primary text-primary border border-primary border-opacity-25 px-3 rounded-pill">
              <?= mysqli_num_rows($generate_report) ?> Records Found
            </span>
          </div>

          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th class="ps-4">Product ID</th>
                  <th>Product Name</th>
                  <th>Test Type</th>
                  <th>Result</th>
                  <th class="text-end pe-4">Testing Date</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_assoc($generate_report)): ?>
                <tr>
                  <td class="ps-4 fw-medium text-muted">#
                    <?= $row['product_id'] ?>
                  </td>
                  <td class="fw-bold text-dark">
                    <?= htmlspecialchars($row['product_name']) ?>
                  </td>
                  <td><span class="text-muted">
                      <?= htmlspecialchars($row['testing_type']) ?>
                    </span></td>
                  <td>
                    <?php 
                      $res = strtolower($row['test_result']);
                      $badgeClass = ($res == 'pass' || $res == 'completed' || $res == 'success') ? 'bg-success' : 'bg-danger';
                      echo "<span class='badge $badgeClass px-3 py-2 rounded-pill' style='font-size: 0.7rem;'>".strtoupper($res)."</span>";
                    ?>
                  </td>
                  <td class="text-end pe-4 small text-muted">
                    <?= date('d M, Y', strtotime($row['testing_date'])) ?>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>

          <div class="p-3 bg-light border-top">
            <form method="post" action="../controller/download_report.php"
              class="row g-2 align-items-center justify-content-end">
              <input type="hidden" name="start_date" value="<?= $starting_date ?>">
              <input type="hidden" name="end_date" value="<?= $ending_date ?>">

              <div class="col-auto">
                <span class="small fw-bold text-muted me-2">EXPORT AS:</span>
              </div>
              <div class="col-auto">
                <select name="format" class="form-select form-select-sm border-secondary shadow-sm"
                  style="width: 150px;" required>
                  <option value="pdf">PDF Document</option>
                  <option value="excel">Excel Sheet</option>
                </select>
              </div>
              <div class="col-auto">
                <button type="submit" class="btn btn-dark btn-sm px-4 shadow-sm">
                  <i class="bi bi-download me-2"></i>Download
                </button>
              </div>
            </form>
          </div>
        </div>

        <?php elseif(isset($_POST['report'])): ?>
        <div class="text-center py-5">
          <i class="bi bi-clipboard-x fs-1 text-muted opacity-25"></i>
          <h5 class="mt-3 text-muted">No data found for this period</h5>
          <p class="small text-muted">Try selecting a different date range.</p>
        </div>
        <?php endif; ?>

      </div>
    </div>
  </div>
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