<?php
session_start();
include 'dbconnect.php';

// Redirect to login if student not logged in
if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}
$regNum = $_SESSION['student'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Events</title>

    <!-- Bootstrap CSS -->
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

        .navbar-brand,
        .nav-link {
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

        .content {
            flex: 1;
            padding: 30px 20px;
            background-color: #e6e6e6;
            margin: 20px auto;
            border-radius: 10px;
            max-width: 1200px;
            width: 100%;
        }

        footer {
            background-color: #4f4f4f;
            color: white;
            text-align: center;
            padding: 10px 0;
            margin-top: auto;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .event-img {
            height: 180px;
            object-fit: cover;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .card-body h5 {
            color: #4f4f4f;
        }

        .card-text small {
            display: block;
            color: #555;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">College Portal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="student_home.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="student_internal.php">Internals</a></li>
                <li class="nav-item"><a class="nav-link" href="student_event.php">Event</a></li>
                <li class="nav-item"><a class="nav-link" href="student_admission.php">Admission</a></li>
                <li class="nav-item"><a class="nav-link" href="student_notice.php">Notice</a></li>
                <li class="nav-item"><a class="nav-link" href="student_staff.php">Staff</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Content Section -->
<div class="content">
    <h3 class="text-center mb-4 text-secondary"> Events</h3>

    <div class="row g-4">
        <?php
        $query = "SELECT * FROM event ORDER BY dated DESC, times DESC";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <?php if (!empty($row['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="card-img-top event-img" alt="Event Image">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($row['details']) ?></p>
                    <p class="card-text">
                        <small><strong>Place:</strong> <?= htmlspecialchars($row['conducted_place']) ?></small>
                        <small><strong>Date:</strong> <?= htmlspecialchars($row['dated']) ?></small>
                        <small><strong>Time:</strong> <?= date('H:i:s', strtotime($row['times'])) ?></small>
                        <small><strong>Department:</strong> <?= htmlspecialchars($row['dep']) ?: 'All' ?></small>
                    </p>
                </div>
            </div>
        </div>
        <?php
            endwhile;
        else:
            echo "<div class='text-center text-muted'>No events found.</div>";
        endif;
        ?>
    </div>
</div>

<!-- Footer -->
<footer>
    &copy; <?= date("Y") ?> College Management System. All rights reserved.
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
