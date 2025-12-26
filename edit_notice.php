<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';

// Get ID from URL
$id = $_GET['id'] ?? '';

if (!$id) {
    $error = "Invalid request. No ID provided.";
} else {
    // Fetch existing data
    $stmt = $conn->prepare("SELECT * FROM notice WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $notice = $result->fetch_assoc();
    $stmt->close();

    if (!$notice) {
        $error = "Notice not found.";
    }
}

// Handle form submission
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
        $stmt = $conn->prepare("UPDATE notice SET notice_id=?, subject_notice=?, notice_details=?, posted_date=?, dep=?, dated=? WHERE id=?");
        $stmt->bind_param("ssssssi", $notice_id, $subject_notice, $notice_details, $posted_date, $dep, $dated, $id);

        if ($stmt->execute()) {
            $success = "Notice updated successfully!";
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
    <title>Edit Notice</title>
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
    <h2 class="mb-4">Edit Notice</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($notice): ?>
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
                            value="<?= htmlspecialchars($_POST['notice_id'] ?? $notice['notice_id']) ?>" />
                        <label for="notice_id">Notice ID *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" name="subject_notice" class="form-control" id="subject_notice" placeholder="Subject" required
                            value="<?= htmlspecialchars($_POST['subject_notice'] ?? $notice['subject_notice']) ?>" />
                        <label for="subject_notice">Subject *</label>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" name="notice_details" class="form-control" id="notice_details" placeholder="Details" required
                            value="<?= htmlspecialchars($_POST['notice_details'] ?? $notice['notice_details']) ?>" />
                        <label for="notice_details">Details *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" name="posted_date" class="form-control" id="posted_date" placeholder="Posted By" required
                            value="<?= htmlspecialchars($_POST['posted_date'] ?? $notice['posted_date']) ?>" />
                        <label for="posted_date">Posted By *</label>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" name="dep" class="form-control" id="dep" placeholder="Department" required
                            value="<?= htmlspecialchars($_POST['dep'] ?? $notice['dep']) ?>" />
                        <label for="dep">Department *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="date" name="dated" class="form-control" id="dated" placeholder="Date" required
                            value="<?= htmlspecialchars($_POST['dated'] ?? $notice['dated']) ?>" />
                        <label for="dated">Date *</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-orange">Update Notice</button>
            <a href="notice.php" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    <?php endif; ?>
</div>

<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
