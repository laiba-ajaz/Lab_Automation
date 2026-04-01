<?php
include_once '../controller/totalUser_controller.php';
include_once '../model/product_test.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$product_test = new ProductTest();
$testing_id = $product_test->generateTestingID();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Product Test - LabCore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            background: #f1f5f9;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-container {
            max-width: 850px;
            width: 100%;
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .header-logo {
            font-weight: 800;
            font-size: 1.5rem;
            color: #0f172a;
            letter-spacing: -1px;
            margin-bottom: 5px;
        }

        .section-divider {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #3b82f6;
            margin: 25px 0 15px 0;
            display: flex;
            align-items: center;
        }

        .section-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e2e8f0;
            margin-left: 15px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #475569;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .btn-submit {
            background: #0f172a;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: #1e293b;
            color: white;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

    <div class="form-container">
        <div class="text-center mb-4">
            <div class="header-logo "><i class="fas fa-flask-vial me-2 "></i>Lab Automation</div>
            <h4 class="fw-bold text-dark">Add Product Test Record</h4>
            <p class="text-muted small">Please fill in all the required technical specifications.</p>
        </div>

        <form action="../controller/producttest_controller.php" method="POST">

            <div class="section-divider">Identification</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Testing ID (Auto-Generated)</label>
                    <input type="text" name="testing_id" class="form-control fw-bold text-primary"
                        value="<?= $testing_id; ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Product ID (Internal)</label>
                    <input type="text" name="product_id" class="form-control" placeholder="10 chars (e.g. PRD0012345)"
                        minlength="10" maxlength="10" pattern="[A-Za-z0-9]{10}" required>
                </div>
            </div>

            <div class="section-divider">Product Specifications</div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Product Code</label>
                    <input type="text" name="product_code" class="form-control" placeholder="PC-9900" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Product Name / Description</label>
                    <input type="text" name="product_name" class="form-control"
                        placeholder="e.g. Electric Transformer Model X" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Product Type</label>
                    <select name="product_type" class="form-select" required>
                        <option value="" selected disabled>Select Category</option>
                        <option>Electronic Component</option>
                        <option>Electrical Machine</option>
                        <option>Power Equipment</option>
                        <option>Measuring Instrument</option>
                        <option>Control Device</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="col-md-6">

                    <label class="form-label">Product Category</label>

                    <input type="text" name="product_category" class="form-control" placeholder="e.g. High Voltage">

                </div>


                <div class="col-md-6">
                    <label class="form-label">Manufacturer / Brand</label>
                    <input type="text" name="manufacturer" class="form-control" placeholder="e.g. Siemens / ABB">
                </div>
            </div>

            <div class="section-divider">Testing Parameters & Results</div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Testing Type</label>
                    <select name="testing_type" class="form-select" required>
                        <option value="" selected disabled>Select Test</option>
                        <option>Voltage Test</option>
                        <option>Current Test</option>
                        <option>Resistance Test</option>
                        <option>Insulation Test</option>
                        <option>Performance Test</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Test Cycle</label>
                    <select name="test_cycle" class="form-select" required>
                        <option>Initial Test</option>
                        <option>Re-Test</option>
                        <option>Final-Test</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Testing Date</label>
                    <input type="date" name="testing_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-success">Final Result</label>
                    <select name="test_result" class="form-select border-success" required>
                        <option value="" disabled selected>Choose Pass/Fail</option>
                        <option value="Pass">Pass</option>
                        <option value="Fail">Fail</option>
                    </select>
                </div>
                <div class="col-md-6">

                    <label class="form-label">Tester Name</label>

                    <input type="hidden" name="tester_id" value="<?php echo $_SESSION['user_id']; ?>">

                    <input type="text" name="tester_name" class="form-control bg-light"
                        value="<?php echo $_SESSION['username'] ?? 'Unknown Tester'; ?>" readonly>

                </div>

                <div class="mt-3">
                    <label class="form-label">Remarks / Observations</label>
                    <textarea name="remarks" class="form-control" rows="2"
                        placeholder="Any specific notes about the test environment or product behavior..."></textarea>
                </div>
                <!-- if role = admin , show logic -->
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <div class="mt-3 p-3 bg-light rounded border">
                    <label class="form-label text-primary">System Status (Admin Only)</label>
                    <select name="status" class="form-select border-primary">
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                        <option value="completed" selected>Completed</option>
                    </select>
                </div>
                <?php endif; ?>

                <div class="row g-2 mt-4">
                    <div class="col-md-8">
                        <button type="submit" name="product_save" class="btn btn-submit w-100 shadow-sm">
                            <i class="bi bi-cloud-arrow-up me-2"></i>Save Product Test Record
                        </button>
                    </div>
                    <div class="col-md-4">
                        <a href="admin_dashboard.php" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x-circle me-1"></i> Cancel
                        </a>
                    </div>
                </div>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>