<?php
include_once '../controller/totalUser_controller.php';
// redirect if not login
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard - Lab Automation</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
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

    .card {
      border: none;
      border-radius: 12px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .icon-box {
      width: 45px;
      height: 45px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
    }

    .bg-soft-blue {
      background: #eff6ff;
      color: #3b82f6;
    }

    .bg-soft-yellow {
      background: #fffbeb;
      color: #f59e0b;
    }

    .bg-soft-green {
      background: #f0fdf4;
      color: #22c55e;
    }

    .bg-soft-red {
      background: #fef2f2;
      color: #ef4444;
    }

    .chart-box {
      height: 300px;
      width: 100%;
    }

    .table thead th {
      background-color: #f8fafc;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.025em;
      color: #64748b;
      padding: 1rem;
    }
  </style>
</head>

<body>
  <div class="d-flex">
    <!-- side bar -->
    <nav class="sidebar shadow">
      <h4 class="text-white text-center mb-0"><i class="fas fa-flask-vial me-2"></i>Lab Automation</h4>
      <div class="mt-4">
        <a class="active" href="admin_dashboard.php"><i class="bi bi-grid-1x2-fill me-3"></i>Dashboard</a>
        <a href="totalUsers.php"><i class="bi bi-people-fill me-3"></i>Users</a>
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
      <!-- top navbar -->
      <nav class="topbar d-flex justify-content-between align-items-center px-4 py-3">
        <h5 class="fw-bold mb-0">Admin Dashboard</h5>
        <div class="d-flex align-items-center bg-white border rounded-pill px-3 py-1 shadow-sm">
          <i class="bi bi-person-circle text-primary me-2 fs-5"></i>
          <span class="small fw-semibold">
            <?= htmlspecialchars($_SESSION['username']) ?>
          </span>
        </div>
      </nav>

      <div class="container-fluid p-4">

        <div class="row align-items-center mb-4">
          <div class="col">
            <h4 class="fw-bold mb-1">Overview</h4>
            <p class="text-muted small mb-0">Quick stats for your laboratory automation system.</p>
          </div>
          <div class="col-auto">
            <a href="product_test.php" class="btn btn-primary px-4 shadow-sm">
              <i class="bi bi-plus-lg me-2"></i>New Test
            </a>
            <a href="report.php" class="btn btn-outline-secondary ms-2 bg-white px-4 shadow-sm">
              <i class="bi bi-file-earmark-pdf me-2"></i>Report
            </a>
          </div>
        </div>

        <div class="row g-4 mb-4">
          <!-- cards -->
          <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div class="icon-box bg-soft-blue"><i class="bi bi-people"></i></div>
                </div>
                <h3 class="fw-bold mb-1">
                  <?= $totaluserscount ?>
                </h3>
                <p class="text-muted small fw-medium mb-0 uppercase">Total Users</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div class="icon-box bg-soft-yellow"><i class="bi bi-hourglass-split"></i></div>
                </div>
                <h3 class="fw-bold mb-1">
                  <?= $totalpendingtestcount ?>
                </h3>
                <p class="text-muted small fw-medium mb-0 uppercase">Pending Tests</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div class="icon-box bg-soft-green"><i class="bi bi-check2-circle"></i></div>
                </div>
                <h3 class="fw-bold mb-1">
                  <?= $completedtestcount ?>
                </h3>
                <p class="text-muted small fw-medium mb-0 uppercase">Completed Tests</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div class="icon-box bg-soft-red"><i class="bi bi-x-circle"></i></div>
                </div>
                <h3 class="fw-bold mb-1">
                  <?= $failedtestcount ?>
                </h3>
                <p class="text-muted small fw-medium mb-0 uppercase">Failed Tests</p>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4 mb-4">
          <div class="col-xl-5">
            <div class="card shadow-sm p-4 h-100">
              <h6 class="fw-bold mb-4 text-dark border-bottom pb-2">Test Distribution</h6>
              <div class="chart-box">
                <canvas id="myChart"></canvas>
              </div>
            </div>
          </div>
          <div class="col-xl-7">
            <div class="card shadow-sm p-4 h-100">
              <h6 class="fw-bold mb-4 text-dark border-bottom pb-2">Staff Productivity</h6>
              <div class="chart-box">
                <canvas id="barchart"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="card shadow-sm overflow-hidden border-0">
          <div class="card-header bg-white py-3 border-0">
            <h6 class="fw-bold mb-0">Recent Activities</h6>
          </div>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th class="ps-4">ID</th>
                  <th>Test Type</th>
                  <th>Tested By</th>
                  <th>Date</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>

                <!-- recent test  activity  logic-->
                <?php if($recenttest && $recenttest->num_rows > 0): $i=1; while($row = $recenttest->fetch_assoc()): ?>
                <tr>
                  <td class="ps-4 text-muted small">
                    <?= $i++ ?>
                  </td>
                  <td class="fw-semibold text-dark">
                    <?= htmlspecialchars($row['testing_type']) ?>
                  </td>
                  <td class="small text-muted">
                    <span class="text-dark fw-medium">
                      <?= htmlspecialchars($row['tester_name']) ?>
                    </span>
                  </td>
                  <td class="text-muted small">
                    <?= date('M d, Y | h:i A', strtotime($row['created_at'])) ?>
                  </td>
                  <td>
                    <?php
                    $status = strtolower(trim($row['status']));

                        $badge = 'bg-warning text-dark';

                       if($status == 'completed') {
                         $badge = 'bg-success';
                         } elseif($status == 'failed') {
                          $badge = 'bg-danger';
                          }

                          echo "<span class='badge $badge rounded-pill px-3 py-2 fw-medium' style='font-size:0.7rem;'>"
                           . strtoupper($status) .
                          "</span>";

                      ?>
                  </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                  <td colspan="5" class="text-center py-5 text-muted">No recent activity recorded</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#64748b';

    // Doughnut Chart
    new Chart(document.getElementById('myChart'), {
      type: 'doughnut',
      data: {
        labels: ['Passed', 'Pending', 'Failed'],
        datasets: [{
          data: [<?= $completedtestcount ?>, <?= $totalpendingtestcount ?>, <?= $failedtestcount ?? 0 ?>],
          backgroundColor: ['#22c55e', '#facc15', '#ef4444'],
          hoverOffset: 10,
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '75%',
        plugins: { legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true } } }
      }
    });

    // Bar Chart
    new Chart(document.getElementById('barchart'), {
      type: 'bar',
      data: {
        labels: <?= json_encode($testerNames) ?>,
        datasets: [{
          label: 'Total Tests Completed',
          data: <?= json_encode($testCounts) ?>,
          backgroundColor: '#3b82f6',
          borderRadius: 8,
          barThickness: 30
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
          x: { grid: { display: false } }
        },
        plugins: { legend: { display: false } }
      }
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