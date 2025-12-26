<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sub_name = trim($_POST['sub_name'] ?? '');
    $internal_type = trim($_POST['internal_type'] ?? '');
    $dated = trim($_POST['dated'] ?? '');

    $reg_nums = $_POST['reg_num'] ?? [];
    $total_marks = $_POST['total_marks'] ?? [];
    $optain_marks = $_POST['optain_marks'] ?? [];

    if (!$sub_name || !$internal_type || !$dated) {
        $error = "Please fill all subject-related fields.";
    } elseif (empty($reg_nums)) {
        $error = "Please add at least one student entry.";
    } else {
        $stmt = $conn->prepare("INSERT INTO internal_marks (reg_num, sub_name, internal_type, total_marks, optain_marks, dated) VALUES (?, ?, ?, ?, ?, ?)");

        foreach ($reg_nums as $index => $reg) {
            $reg = trim($reg);
            $total = trim($total_marks[$index]);
            $optain = trim($optain_marks[$index]);

            if (!$reg || !is_numeric($total) || !is_numeric($optain)) {
                $error = "Invalid entry for student $index. Please ensure all fields are correct.";
                break;
            }

            $stmt->bind_param("sssdds", $reg, $sub_name, $internal_type, $total, $optain, $dated);
            if (!$stmt->execute()) {
                $error = "Database error on student $index: " . $conn->error;
                break;
            }
        }

        if (!$error) {
            $success = "All marks added successfully!";
            $_POST = []; // Clear form
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Internal Marks</title>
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
        }
        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0%;
            height: 2px;
            background-color: orange;
            transition: width 0.3s;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .container {
            flex: 1;
            padding: 20px;
            background-color: #e6e6e6;
            margin: 20px auto;
            border-radius: 10px;
            max-width: 1000px;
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
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">College Portal</a>
        <div class="collapse navbar-collapse">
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
    <h2 class="mb-4">Add Internal Marks</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" id="marksForm">
        <!-- First Row: Subject Info -->
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="sub_name" class="form-control" id="sub_name" placeholder="Subject Name" required
                           value="<?= htmlspecialchars($_POST['sub_name'] ?? '') ?>" />
                    <label for="sub_name">Subject Name *</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="date" name="dated" class="form-control" id="dated" required
                           value="<?= htmlspecialchars($_POST['dated'] ?? '') ?>" />
                    <label for="dated">Date *</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <select name="internal_type" id="internal_type" class="form-select" required>
            <option value="" disabled <?= empty($_POST['internal_type']) ? 'selected' : '' ?>>Choose...</option>
            <option value="1" <?= ($_POST['internal_type'] ?? '') === '1' ? 'selected' : '' ?>>1</option>
            <option value="2" <?= ($_POST['internal_type'] ?? '') === '2' ? 'selected' : '' ?>>2</option>
            <option value="3" <?= ($_POST['internal_type'] ?? '') === '3' ? 'selected' : '' ?>>3</option>
        </select>
        <label for="internal_type">Internal Type *</label>
                </div>
            </div>
        </div>

        <!-- Second Row: Student Marks Entry -->
        <div id="marksContainer">
            <div class="row g-3 mb-3 marksRow">
                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="text" name="reg_num[]" class="form-control" placeholder="Register Number" required />
                        <label>Register Number *</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="number" name="total_marks[]" class="form-control" placeholder="Total Marks" required />
                        <label>Total Marks *</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="number" name="optain_marks[]" class="form-control" placeholder="Obtained Marks" required />
                        <label>Obtained Marks *</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add More Button -->
        <div class="mb-3">
            <button type="button" class="btn btn-secondary" onclick="addMore()">+ Add More</button>
        </div>

        <button type="submit" class="btn btn-orange">Submit Marks</button>
        <a href="internal.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script>
function addMore() {
    const container = document.getElementById('marksContainer');
    const row = document.createElement('div');
    row.className = 'row g-3 mb-3 marksRow';
    row.innerHTML = `
        <div class="col-md-4">
            <div class="form-floating">
                <input type="text" name="reg_num[]" class="form-control" placeholder="Register Number" required />
                <label>Register Number *</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-floating">
                <input type="number" name="total_marks[]" class="form-control" placeholder="Total Marks" required />
                <label>Total Marks *</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-floating">
                <input type="number" name="optain_marks[]" class="form-control" placeholder="Obtained Marks" required />
                <label>Obtained Marks *</label>
            </div>
        </div>
    `;
    container.appendChild(row);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
