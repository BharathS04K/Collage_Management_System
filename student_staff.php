<?php
session_start();
include 'dbconnect.php';

// Check if student is logged in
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
    <title>Staff List</title>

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

<!-- Content -->
<div class="content">
    <h3 class="text-center mb-4 text-secondary">Staff Directory</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped bg-white">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Staff ID</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Address</th>
                    <th>Department</th>
                    <th>Specialist</th>
                    <th>Type</th>
                    
                </tr>
            </thead>
            <tbody class="text-center">
                <?php
                $query = "SELECT * FROM staff ORDER BY dated DESC, times DESC";
                $result = mysqli_query($conn, $query);
                $count = 1;

                if ($result && mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= htmlspecialchars($row['staff_id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['mob_num']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['city']) ?></td>
                    <td><?= htmlspecialchars($row['post_add']) ?></td>
                    <td><?= htmlspecialchars($row['dep']) ?></td>
                    <td><?= htmlspecialchars($row['specilist']) ?></td>
                    <td><?= htmlspecialchars($row['staff_type']) ?></td>
                    
                </tr>
                <?php
                    endwhile;
                else:
                    echo "<tr><td colspan='12' class='text-muted'>No staff records found.</td></tr>";
                endif;
                ?>
            </tbody>
        </table>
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
