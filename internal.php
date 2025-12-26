<?php
session_start();
include 'dbconnect.php';

// Handle deletion
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM internal_marks WHERE id = ?");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        header("Location: internal.php?msg=deleted");
    } else {
        header("Location: internal.php?msg=error");
    }
    $stmt->close();
    exit();
}

// Fetch internal marks
$sql = "SELECT * FROM internal_marks";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Internal Marks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f2f2f2; display: flex; flex-direction: column; min-height: 100vh; }
        .navbar { background-color: #4f4f4f; }
        .navbar-brand, .nav-link { color: #fff !important; position: relative; }
        .nav-link::after {
            content: ""; position: absolute; left: 0; bottom: -5px;
            width: 0%; height: 2px; background-color: orange;
            transition: width 0.3s ease-in-out;
        }
        .nav-link:hover::after { width: 100%; }
        .nav-link:hover { color: #ccc !important; }
        .content {
            flex: 1; padding: 20px; background-color: #e6e6e6;
            margin: 20px auto; border-radius: 10px; width: 95%;
        }
        footer {
            background-color: #4f4f4f; color: white; text-align: center;
            padding: 10px 0; margin-top: auto;
        }
        .btn-orange { background-color: orange; color: white; }
        .btn-orange:hover { background-color: darkorange; }
        thead th {
            position: relative;
        }
        thead th:hover::after {
            content: ""; position: absolute; bottom: 5px;
            left: 0; height: 2px; width: 100%; background-color: orange;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #666 !important;
            background-color: #e0e0e0 !important;
            border: 1px solid #ccc !important;
            border-radius: 4px;
            margin: 0 2px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            color: #333 !important;
            background-color: #d3d3d3 !important;
            border-color: #bbb !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            color: white !important;
            background-color: #6e6e6e !important;
            border: 1px solid #444 !important;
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

<!-- Content -->
<div class="content">
    <h2 class="mb-4">Internal Marks</h2>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'deleted'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Record deleted successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif ($_GET['msg'] === 'error'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Error deleting record. Please try again.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <a href="add_marks.php" class="btn btn-orange mb-3">+ Add Internal Marks</a>

    <div class="table-responsive">
        <table id="internalTable" class="table table-striped table-bordered table-hover">
            <thead style="background-color: #6e6e6e; color: white;">
                <tr>
                    <th>S.No.</th>
                    <th>Reg No</th>
                    <th>Subject</th>
                    <th>Type</th>
                    <th>Total</th>
                    <th>Obtained</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $serial = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $serial++ ?></td>
                            <td><?= htmlspecialchars($row['reg_num']) ?></td>
                            <td><?= htmlspecialchars($row['sub_name']) ?></td>
                            <td><?= htmlspecialchars($row['internal_type']) ?></td>
                            <td><?= htmlspecialchars($row['total_marks']) ?></td>
                            <td><?= htmlspecialchars($row['optain_marks']) ?></td>
                            <td><?= date("d M Y", strtotime($row['dated'])) ?></td>
                            <td><?= date("H:i:s", strtotime($row['times'])) ?></td>
                            <td>
                                <a href="edit_marks.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="internal.php?delete_id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" title="Delete"
                                   onclick="return confirm('Delete this record?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center">No internal records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Footer -->
<footer>&copy; <?= date("Y") ?> College Management System. All rights reserved.</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#internalTable').DataTable();
    });
</script>
</body>
</html>
