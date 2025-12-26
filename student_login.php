<?php
session_start();
include 'dbconnect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg = $_POST['reg_num'] ?? '';
    $password = $_POST['password'] ?? '';

    $reg = mysqli_real_escape_string($conn, $reg);
    $password = mysqli_real_escape_string($conn, $password);

    $query = "SELECT * FROM student WHERE reg_num='$reg' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $_SESSION['student'] = $reg;
        header("Location: student_home.php");
        exit();
    } else {
        $error = "Invalid Register Number or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(to right, #d6d6d6, #f1f1f1);
            font-family: 'Segoe UI', sans-serif;
        }
        .login-box {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .form-control:focus {
            border-color: #6c757d;
            box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.25);
        }
        .form-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        .input-group {
            position: relative;
        }
        .input-group .form-control {
            padding-left: 2.5rem;
        }
        .btn-grey {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        .btn-grey:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="login-box">
        <h3 class="text-center mb-4 text-secondary">Student Login</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 input-group">
                <i class="fa fa-id-card form-icon"></i>
                <input type="text" name="reg_num" class="form-control" placeholder="Enter Register Number" required />
            </div>
            <div class="mb-3 input-group">
                <i class="fa fa-lock form-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required />
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-grey">
                    <i class="fa fa-sign-in-alt me-2"></i>Login
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
