<?php
session_start();
include 'dbconnect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $photo_id = trim($_POST['photo_id'] ?? '');
    $photo_description = trim($_POST['photo_description'] ?? '');
    $dated = trim($_POST['dated'] ?? '');
    
    $image_name = '';
    
    if (!$photo_id || !$photo_description || !$dated || !isset($_FILES['image'])) {
        $error = "Please fill all required fields.";
    } else {
        // Image upload handling
        $targetDir = "uploads/";
        $image_name = basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $image_name;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Validate image file
        $validExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $validExtensions)) {
            $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
        } elseif (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO gallery (photo_id, image_name, photo_description, dated) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $photo_id, $image_name, $photo_description, $dated);
            
            if ($stmt->execute()) {
                $success = "Image added successfully!";
                $_POST = [];
            } else {
                $error = "Database error: " . $conn->error;
            }
            $stmt->close();
        } else {
            $error = "Failed to upload the image.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Gallery Image</title>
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
    <h2 class="mb-4">Add Gallery Image</h2>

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
                        value="<?= htmlspecialchars($_POST['photo_id'] ?? '') ?>" />
                    <label for="photo_id">Photo ID *</label>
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

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="image" class="form-label">Upload Image *</label>
                <input type="file" name="image" class="form-control" id="image" required />
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <textarea name="photo_description" class="form-control" id="photo_description" placeholder="Description" style="height: 100px" required><?= htmlspecialchars($_POST['photo_description'] ?? '') ?></textarea>
                    <label for="photo_description">Description *</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-orange">Add Image</button>
        <a href="gallery.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
