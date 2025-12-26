<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staff_id = trim($_POST['staff_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $mob_num = trim($_POST['mob_num'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $post_add = trim($_POST['post_add'] ?? '');
    $dep = trim($_POST['dep'] ?? '');
    $specilist = trim($_POST['specilist'] ?? '');
    $staff_type = trim($_POST['staff_type'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $dated = trim($_POST['dated'] ?? '');

    // Basic validation
    if (!$staff_id || !$name || !$mob_num || !$email || !$dated) {
        $error = "Please fill all required fields (Staff ID, Name, Mobile, Email, Date).";
    } 
    elseif (!preg_match('/^\d{10}$/', $mob_num)) {
        // Mobile number must be exactly 10 digits
        $error = "Please enter a valid 10-digit mobile number.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    else {
        // Everything looks good, insert into DB
        $stmt = $conn->prepare("INSERT INTO staff (staff_id, name, mob_num, email, city, post_add, dep, specilist, staff_type, password, dated) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssss", $staff_id, $name, $mob_num, $email, $city, $post_add, $dep, $specilist, $staff_type, $password, $dated);

        if ($stmt->execute()) {
            $success = "Staff added successfully!";
            // Clear POST data to reset form after success
            $_POST = [];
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
    <title>Add Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        /* Same CSS as before */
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

<!-- Navbar -->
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

<!-- Content -->
<div class="container">
    <h2 class="mb-4">Add New Staff</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
   <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

    <form method="POST" action="">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="staff_id" class="form-control" id="staff_id" placeholder="Staff ID" required
                        value="<?= htmlspecialchars($_POST['staff_id'] ?? '') ?>" />
                    <label for="staff_id">Staff ID *</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="name" class="form-control" id="name" placeholder="Name" required
                        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" />
                    <label for="name">Name *</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="tel" name="mob_num" class="form-control" id="mob_num" placeholder="Mobile Number" required
                        pattern="\d{10}"
                        title="Enter exactly 10 digits"
                        value="<?= htmlspecialchars($_POST['mob_num'] ?? '') ?>" />
                    <label for="mob_num">Mobile Number *</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="email" name="email" class="form-control" id="email" placeholder="Email" required
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
                    <label for="email">Email *</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="city" class="form-control" id="city" placeholder="City"
                        value="<?= htmlspecialchars($_POST['city'] ?? '') ?>" />
                    <label for="city">City</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="post_add" class="form-control" id="post_add" placeholder="Post Address"
                        value="<?= htmlspecialchars($_POST['post_add'] ?? '') ?>" />
                    <label for="post_add">Post Address</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="dep" class="form-control" id="dep" placeholder="Department"
                        value="<?= htmlspecialchars($_POST['dep'] ?? '') ?>" />
                    <label for="dep">Department</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="specilist" class="form-control" id="specilist" placeholder="Specialist"
                        value="<?= htmlspecialchars($_POST['specilist'] ?? '') ?>" />
                    <label for="specilist">Specialist</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="staff_type" class="form-control" id="staff_type" placeholder="Staff Type"
                        value="<?= htmlspecialchars($_POST['staff_type'] ?? '') ?>" />
                    <label for="staff_type">Staff Type</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password" />
                    <label for="password">Password</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="date" name="dated" class="form-control" id="dated" placeholder="Date" required
                        value="<?= htmlspecialchars($_POST['dated'] ?? '') ?>" />
                    <label for="dated">Date *</label>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>

        <button type="submit" class="btn btn-orange">Add Staff</button>
        <a href="staff.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<!-- Footer -->
<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
