<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notice_id = trim($_POST['notice_id'] ?? '');
    $subject_notice = trim($_POST['subject_notice'] ?? '');
    $notice_details = trim($_POST['notice_details'] ?? '');
    $posted_date = trim($_POST['posted_date'] ?? '');
    $dep = trim($_POST['dep'] ?? '');
    $dated = trim($_POST['dated'] ?? '');

    if (!$notice_id || !$subject_notice || !$notice_details || !$posted_date || !$dep || !$dated) {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO notice (notice_id, subject_notice, notice_details, posted_date, dep, dated) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $notice_id, $subject_notice, $notice_details, $posted_date, $dep, $dated);

        if ($stmt->execute()) {
            $success = "Notice added successfully!";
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
    <meta charset="UTF-8">
    <title>Add Notice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <h2 class="mb-4">Add New Notice</h2>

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
                    <input type="text" name="notice_id" class="form-control" id="notice_id" placeholder="Notice ID" required
                        value="<?= htmlspecialchars($_POST['notice_id'] ?? '') ?>" />
                    <label for="notice_id">Notice ID *</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="subject_notice" class="form-control" id="subject_notice" placeholder="Subject" required
                        value="<?= htmlspecialchars($_POST['subject_notice'] ?? '') ?>" />
                    <label for="subject_notice">Subject *</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="notice_details" class="form-control" id="notice_details" placeholder="Details" required
                        value="<?= htmlspecialchars($_POST['notice_details'] ?? '') ?>" />
                    <label for="notice_details">Details *</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="posted_date" class="form-control" id="posted_date" placeholder="Posted By" required
                        value="<?= htmlspecialchars($_POST['posted_date'] ?? '') ?>" />
                    <label for="posted_date">Posted By *</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="dep" class="form-control" id="dep" placeholder="Department" required
                        value="<?= htmlspecialchars($_POST['dep'] ?? '') ?>" />
                    <label for="dep">Department *</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="date" name="dated" class="form-control" id="dated" placeholder="Date" required
                        value="<?= htmlspecialchars($_POST['dated'] ?? '') ?>" />
                    <label for="dated">Date *</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-orange">Add Notice</button>
        <a href="notice.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
