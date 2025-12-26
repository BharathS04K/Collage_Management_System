<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';
$student = [];

// Get reg_num from query param
$reg_num = $_GET['reg_num'] ?? '';

// Fetch student data
if ($reg_num) {
    $stmt = $conn->prepare("SELECT * FROM student WHERE reg_num = ?");
    $stmt->bind_param("s", $reg_num);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows) {
        $student = $result->fetch_assoc();
    } else {
        $error = "Student not found.";
    }
    $stmt->close();
} else {
    $error = "Invalid or missing registration number.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $mob_num = trim($_POST['mob_num'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $post_add = trim($_POST['post_add'] ?? '');
    $sem = trim($_POST['sem'] ?? '');
    $dep = trim($_POST['dep'] ?? '');
    $division = trim($_POST['division'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $dated = trim($_POST['dated'] ?? '');

    if (!$name || !$mob_num || !$email || !$dated) {
        $error = "Please fill all required fields (Name, Mobile, Email, Date).";
    } elseif (!preg_match('/^\d{10}$/', $mob_num)) {
        $error = "Please enter a valid 10-digit mobile number.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare("UPDATE student SET name=?, mob_num=?, email=?, city=?, post_add=?, sem=?, dep=?, division=?, password=?, dated=? WHERE reg_num=?");
        $stmt->bind_param("sssssssssss", $name, $mob_num, $email, $city, $post_add, $sem, $dep, $division, $password, $dated, $reg_num);

        if ($stmt->execute()) {
            $success = "Student updated successfully!";
            // Refresh data to show updated info
            $student = $_POST;
            $student['reg_num'] = $reg_num;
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
    <title>Edit Student</title>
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
    <h2 class="mb-4">Edit Student</h2>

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
                    <input type="text" id="reg_num" class="form-control" value="<?= htmlspecialchars($student['reg_num'] ?? '') ?>" disabled />
                    <label for="reg_num">Registration Number</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="name" id="name" class="form-control" required
                        value="<?= htmlspecialchars($student['name'] ?? '') ?>" />
                    <label for="name">Name *</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="tel" name="mob_num" id="mob_num" class="form-control" pattern="\d{10}" title="Enter exactly 10 digits"
                        value="<?= htmlspecialchars($student['mob_num'] ?? '') ?>" />
                    <label for="mob_num">Mobile Number *</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="email" name="email" id="email" class="form-control" required
                        value="<?= htmlspecialchars($student['email'] ?? '') ?>" />
                    <label for="email">Email *</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="city" id="city" class="form-control"
                        value="<?= htmlspecialchars($student['city'] ?? '') ?>" />
                    <label for="city">City</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="post_add" id="post_add" class="form-control"
                        value="<?= htmlspecialchars($student['post_add'] ?? '') ?>" />
                    <label for="post_add">Post Address</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="sem" id="sem" class="form-control"
                        value="<?= htmlspecialchars($student['sem'] ?? '') ?>" />
                    <label for="sem">Semester</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="dep" id="dep" class="form-control"
                        value="<?= htmlspecialchars($student['dep'] ?? '') ?>" />
                    <label for="dep">Department</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="division" id="division" class="form-control"
                        value="<?= htmlspecialchars($student['division'] ?? '') ?>" />
                    <label for="division">Division</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="password" id="password" class="form-control"
                        value="<?= htmlspecialchars($student['password'] ?? '') ?>" />
                    <label for="password">Password</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="date" name="dated" id="dated" class="form-control" required
                        value="<?= htmlspecialchars($student['dated'] ?? '') ?>" />
                    <label for="dated">Date *</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-orange">Update Student</button>
        <a href="student.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
