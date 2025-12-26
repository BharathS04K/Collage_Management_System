<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';
$marks = [];

$id = $_GET['id'] ?? '';

// Fetch mark record
if ($id && is_numeric($id)) {
    $stmt = $conn->prepare("SELECT * FROM internal_marks WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows) {
        $marks = $result->fetch_assoc();
    } else {
        $error = "Record not found.";
    }
    $stmt->close();
} else {
    $error = "Invalid record ID.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_num = trim($_POST['reg_num'] ?? '');
    $sub_name = trim($_POST['sub_name'] ?? '');
    $internal_type = trim($_POST['internal_type'] ?? '');
    $total_marks = trim($_POST['total_marks'] ?? '');
    $optain_marks = trim($_POST['optain_marks'] ?? '');
    $dated = trim($_POST['dated'] ?? '');

    if (!$reg_num || !$sub_name || !$internal_type || !$total_marks || !$optain_marks || !$dated) {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $conn->prepare("UPDATE internal_marks SET reg_num=?, sub_name=?, internal_type=?, total_marks=?, optain_marks=?, dated=? WHERE id=?");
        $stmt->bind_param("ssssssi", $reg_num, $sub_name, $internal_type, $total_marks, $optain_marks, $dated, $id);

        if ($stmt->execute()) {
            $success = "Internal marks updated successfully!";
            $marks = $_POST;
            $marks['id'] = $id;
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
    <title>Edit Marks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f2f2f2;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar { background-color: #4f4f4f; }
        .navbar-brand, .nav-link { color: #fff !important; position: relative; }
        .nav-link::after {
            content: ""; position: absolute; bottom: -5px; left: 0;
            width: 0%; height: 2px; background-color: orange;
            transition: width 0.3s ease-in-out;
        }
        .nav-link:hover::after { width: 100%; }
        .nav-link:hover { color: #ccc !important; }
        .container {
            flex: 1; padding: 20px; background-color: #e6e6e6;
            margin: 20px auto; border-radius: 10px; max-width: 900px;
        }
        footer {
            background-color: #4f4f4f; color: white;
            text-align: center; padding: 10px 0; margin-top: auto;
        }
        .btn-orange { background-color: orange; color: white; }
        .btn-orange:hover { background-color: darkorange; }
        .form-floating > input, .form-floating > select {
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
                <li class="nav-item"><a class="nav-link" href="staff_home.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="internal.php">Internal Marks</a></li>
                <li class="nav-item"><a class="nav-link" href="notice.php">Notice</a></li>
                <li class="nav-item"><a class="nav-link" href="event.php">Event</a></li>
                <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Edit Internal Marks</h2>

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
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="reg_num" class="form-control" id="reg_num" required
                        value="<?= htmlspecialchars($marks['reg_num'] ?? '') ?>" />
                    <label for="reg_num">Reg No *</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="sub_name" class="form-control" id="sub_name" required
                        value="<?= htmlspecialchars($marks['sub_name'] ?? '') ?>" />
                    <label for="sub_name">Subject *</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
    <div class="form-floating">
        <input type="text" name="internal_type" class="form-control" id="internal_type" required
            value="<?= htmlspecialchars($marks['internal_type'] ?? '') ?>" />
        <label for="internal_type">Internal Type *</label>
    </div>
</div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="number" name="total_marks" class="form-control" id="total_marks" required
                        value="<?= htmlspecialchars($marks['total_marks'] ?? '') ?>" />
                    <label for="total_marks">Total Marks *</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="number" name="optain_marks" class="form-control" id="optain_marks" required
                        value="<?= htmlspecialchars($marks['optain_marks'] ?? '') ?>" />
                    <label for="optain_marks">Obtained Marks *</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="date" name="dated" class="form-control" id="dated" required
                        value="<?= htmlspecialchars($marks['dated'] ?? '') ?>" />
                    <label for="dated">Date *</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-orange">Update Marks</button>
        <a href="internal.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
