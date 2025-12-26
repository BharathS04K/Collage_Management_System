<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';
$gallery = null;

// Get gallery record id from query string
$id = $_GET['id'] ?? null;
if (!$id) {
    die("No gallery ID specified.");
}

// Fetch existing gallery record
$stmt = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("Gallery record not found.");
}
$gallery = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $photo_id = trim($_POST['photo_id'] ?? '');
    $photo_description = trim($_POST['photo_description'] ?? '');
    $dated = trim($_POST['dated'] ?? '');
    $image_name = $gallery['image_name']; // default keep old image

    if (!$photo_id || !$photo_description || !$dated) {
        $error = "Please fill all required fields.";
    } else {
        // Check if a new image file was uploaded
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $targetDir = "uploads/";
            $newImageName = basename($_FILES["image"]["name"]);
            $targetFile = $targetDir . $newImageName;
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $validExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($imageFileType, $validExtensions)) {
                $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
            } else {
                // Try to move uploaded file
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                    // Delete old image file if exists and different
                    if ($gallery['image_name'] && file_exists($targetDir . $gallery['image_name']) && $gallery['image_name'] !== $newImageName) {
                        unlink($targetDir . $gallery['image_name']);
                    }
                    $image_name = $newImageName;
                } else {
                    $error = "Failed to upload the new image.";
                }
            }
        }

        if (!$error) {
            // Update database
            $stmt = $conn->prepare("UPDATE gallery SET photo_id = ?, image_name = ?, photo_description = ?, dated = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $photo_id, $image_name, $photo_description, $dated, $id);

            if ($stmt->execute()) {
                $success = "Gallery updated successfully!";
                // Refresh $gallery data after update
                $gallery['photo_id'] = $photo_id;
                $gallery['photo_description'] = $photo_description;
                $gallery['dated'] = $dated;
                $gallery['image_name'] = $image_name;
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
    <title>Edit Gallery Image</title>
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
        .current-image {
            max-height: 150px;
            border-radius: 5px;
            margin-top: 5px;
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
    <h2 class="mb-4">Edit Gallery Image</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="photo_id" class="form-control" id="photo_id" placeholder="Photo ID" required
                        value="<?= htmlspecialchars($_POST['photo_id'] ?? $gallery['photo_id']) ?>" />
                    <label for="photo_id">Photo ID *</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="date" name="dated" class="form-control" id="dated" placeholder="Date" required
                        value="<?= htmlspecialchars($_POST['dated'] ?? $gallery['dated']) ?>" />
                    <label for="dated">Date *</label>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="image" class="form-label">Upload New Image (optional)</label>
                <input type="file" name="image" class="form-control" id="image" accept=".jpg,.jpeg,.png,.gif" />
                <?php if ($gallery['image_name']): ?>
                    <img src="uploads/<?= htmlspecialchars($gallery['image_name']) ?>" alt="Current Image" class="current-image" />
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <textarea name="photo_description" class="form-control" id="photo_description" placeholder="Description" style="height: 100px" required><?= htmlspecialchars($_POST['photo_description'] ?? $gallery['photo_description']) ?></textarea>
                    <label for="photo_description">Description *</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-orange">Update Gallery</button>
        <a href="gallery.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
