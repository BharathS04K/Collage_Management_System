<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: event.php");
    exit();
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM event WHERE id = $id");

if (!$result || $result->num_rows === 0) {
    header("Location: event.php?msg=notfound");
    exit();
}

$event = $result->fetch_assoc();
$existing_image = $event['image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $place = trim($_POST['conducted_place'] ?? '');
    $dated = trim($_POST['dated'] ?? '');
    $dep = trim($_POST['dep'] ?? '');
    $image = $existing_image;

    // Handle image upload if a new file is selected
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowed)) {
            $error = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        } elseif (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $error = "Error uploading image.";
        }
    }

    if (!$error) {
        if (!$name || !$details || !$place || !$dated || !$dep) {
            $error = "Please fill in all required fields.";
        } else {
            $stmt = $conn->prepare("UPDATE event SET name=?, details=?, image=?, conducted_place=?, dated=?, dep=? WHERE id=?");
            $stmt->bind_param("ssssssi", $name, $details, $image, $place, $dated, $dep, $id);

            if ($stmt->execute()) {
                $success = "Event updated successfully!";
            } else {
                $error = "Database error: " . $conn->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body { background-color: #f2f2f2; display: flex; flex-direction: column; min-height: 100vh; }
        .navbar { background-color: #4f4f4f; }
        .navbar-brand, .nav-link { color: #ffffff !important; }
        .nav-link::after {
            content: ""; position: absolute; left: 0; bottom: -5px;
            width: 0%; height: 2px; background-color: orange; transition: width 0.3s;
        }
        .nav-link:hover::after { width: 100%; }
        .container { flex: 1; padding: 20px; background-color: #e6e6e6;
            margin: 20px auto; border-radius: 10px; max-width: 900px; width: 95%; }
        footer { background-color: #4f4f4f; color: white; text-align: center; padding: 10px 0; margin-top: auto; }
        .btn-orange { background-color: orange; color: white; }
        .btn-orange:hover { background-color: darkorange; }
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
    <h2 class="mb-4">Edit Event</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <!-- Row 1: Event Name + Place -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="name" class="form-control" id="name" required
                        value="<?= htmlspecialchars($_POST['name'] ?? $event['name']) ?>" />
                    <label for="name">Event Name *</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="conducted_place" class="form-control" id="conducted_place" required
                        value="<?= htmlspecialchars($_POST['conducted_place'] ?? $event['conducted_place']) ?>" />
                    <label for="conducted_place">Place *</label>
                </div>
            </div>
        </div>

        <!-- Row 2: Details -->
        <div class="mb-3">
            <label for="details" class="form-label">Event Details *</label>
            <textarea class="form-control" name="details" id="details" rows="4" required><?= htmlspecialchars($_POST['details'] ?? $event['details']) ?></textarea>
        </div>

        <!-- Row 3: Image + Date -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="image" class="form-label">Event Image</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*" />
                <?php if ($existing_image): ?>
                    <div class="mt-2">
                        <strong>Current:</strong><br />
                        <img src="uploads/<?= htmlspecialchars($existing_image) ?>" width="60" height="60" style="object-fit:cover;" />
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label for="dated" class="form-label">Date *</label>
                <input type="date" name="dated" id="dated" class="form-control" required
                    value="<?= htmlspecialchars($_POST['dated'] ?? $event['dated']) ?>" />
            </div>
        </div>

        <!-- Row 4: Department -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="dep" class="form-label">Department *</label>
                <input type="text" name="dep" id="dep" class="form-control" required
                    value="<?= htmlspecialchars($_POST['dep'] ?? $event['dep']) ?>" />
            </div>
            <div class="col-md-6"></div>
        </div>

        <button type="submit" class="btn btn-orange">Update Event</button>
        <a href="event.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
