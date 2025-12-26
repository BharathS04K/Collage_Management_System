<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';
$admission = [];

// Get id from query param
$id = $_GET['id'] ?? '';

// Fetch admission data
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM admission WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows) {
        $admission = $result->fetch_assoc();
    } else {
        $error = "Admission record not found.";
    }
    $stmt->close();
} else {
    $error = "Invalid or missing admission ID.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_num = trim($_POST['reg_num'] ?? '');
    $total_fee_amount = trim($_POST['total_fee_amount'] ?? '');
    $balance_amount = trim($_POST['balance_amount'] ?? '');
    $paid_amount = trim($_POST['paid_amount'] ?? '');
    $dated = trim($_POST['dated'] ?? '');

    if (!$reg_num || !$total_fee_amount || !$balance_amount || !$paid_amount || !$dated) {
        $error = "Please fill all required fields.";
    } elseif (!is_numeric($total_fee_amount) || !is_numeric($balance_amount) || !is_numeric($paid_amount)) {
        $error = "Fee amounts must be numeric.";
    } else {
        $stmt = $conn->prepare("UPDATE admission SET reg_num=?, total_fee_amount=?, balance_amount=?, paid_amount=?, dated=? WHERE id=?");
        $stmt->bind_param("sssssi", $reg_num, $total_fee_amount, $balance_amount, $paid_amount, $dated, $id);

        if ($stmt->execute()) {
            $success = "Admission updated successfully!";
            // Refresh data to show updated info
            $admission = $_POST;
            $admission['id'] = $id;
        } else {
            $error = "Database error: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Admission</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f2f2f2;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar {
            background-color: #4f4f4f;
        }
        .navbar-brand, .nav-link {
            color: #ffffff !important;
            position: relative;
        }
        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0%;
            height: 2px;
            background-color: orange;
            transition: width 0.3s ease-in-out;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .nav-link:hover {
            color: #cccccc !important;
        }
        .container {
            flex: 1;
            padding: 20px;
            background-color: #e6e6e6;
            margin: 20px auto;
            border-radius: 10px;
            max-width: 900px;
            width: 95%;
        }
        footer {
            background-color: #4f4f4f;
            color: white;
            text-align: center;
            padding: 10px 0;
            margin-top: auto;
        }
        .btn-orange {
            background-color: orange;
            color: white;
        }
        .btn-orange:hover {
            background-color: darkorange;
        }
        .form-floating > input,
        .form-floating > select {
            height: calc(3.5rem + 2px);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">College Portal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="admin_home.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="staff.php">Staff</a></li>
                <li class="nav-item"><a class="nav-link" href="student.php">Student</a></li>
                <li class="nav-item"><a class="nav-link" href="admission.php">Admission</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Edit Admission</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="reg_num" id="reg_num" class="form-control" required
                        value="<?= htmlspecialchars($admission['reg_num'] ?? '') ?>" />
                    <label for="reg_num">Registration Number *</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="total_fee_amount" id="total_fee_amount" class="form-control" required
                        value="<?= htmlspecialchars($admission['total_fee_amount'] ?? '') ?>" />
                    <label for="total_fee_amount">Total Fee Amount *</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="balance_amount" id="balance_amount" class="form-control" required
                        value="<?= htmlspecialchars($admission['balance_amount'] ?? '') ?>" />
                    <label for="balance_amount">Balance Amount *</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="paid_amount" id="paid_amount" class="form-control" required
                        value="<?= htmlspecialchars($admission['paid_amount'] ?? '') ?>" />
                    <label for="paid_amount">Paid Amount *</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-floating">
                    <input type="date" name="dated" id="dated" class="form-control" required
                        value="<?= htmlspecialchars($admission['dated'] ?? '') ?>" />
                    <label for="dated">Date *</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-orange">Update Admission</button>
        <a href="admission.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
