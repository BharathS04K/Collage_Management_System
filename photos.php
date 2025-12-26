<?php include 'dbconnect.php'; 

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CMS</title>

	<!-- Google font -->
	<link href="https://fonts.googleapis.com/css?family=Lato:700%7CMontserrat:400,600" rel="stylesheet">

	<!-- Bootstrap -->
	<link type="text/css" rel="stylesheet" href="css/bootstrap.min.css"/>

	<!-- Font Awesome Icon -->
	<link rel="stylesheet" href="css/font-awesome.min.css">

	<!-- Custom stylesheet -->
	<link type="text/css" rel="stylesheet" href="css/gallery.css"/>

</head>
<body>

<!-- Header -->
<header id="header">
	<div class="container">
		<div class="navbar-header">
			<!-- Logo -->
			<div class="navbar-brand">
				<a class="logo" href="index.html">
					<img src="logo.jpg" alt="logo">
				</a>
			</div>
			<!-- /Logo -->
			<button class="navbar-toggle"><span></span></button>
		</div>

		<!-- Navigation -->
		<nav id="nav">
			<ul class="main-menu nav navbar-nav navbar-right">
				 <li><a href="index.html">Home</a></li>
    <li><a href="department.html">Department</a></li>
    <li><a href="course.html">Courses</a></li>
    <li><a href="photos.php">Gallery</a></li>
	<li><a href="ncc.html">NCC</a></li>
    <li><a href="contact.html">Contact</a></li>
			</ul>
		</nav>
		<!-- /Navigation -->
	</div>
</header>
<!-- /Header -->

<!-- Hero-area -->
<div class="hero-area section">
	<div class="bg-image bg-parallax overlay" style="background-image:url(clg01.jpg)"></div>
	<div class="container">
		<div class="row">
			<div class="col-md-10 col-md-offset-1 text-center">
				<ul class="hero-area-tree">
					<li><a href="index.html">Home</a></li>
					<li>Gallery</li>
				</ul>
				<h1 class="white-text">Gallery Page</h1>
			</div>
		</div>
	</div>
</div>
</div>
<!-- /Blog -->
<?php
// Pagination settings
$limit = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start_from = ($page - 1) * $limit;

// Fetch images from DB
$query = "SELECT * FROM gallery ORDER BY id DESC LIMIT $start_from, $limit";
$result = mysqli_query($conn, $query);
?>

<div class="container my-5">
    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <img src="uploads/<?php echo htmlspecialchars($row['image_name']); ?>" class="card-img-top" alt="Image" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <p class="card-text"><?php echo htmlspecialchars($row['photo_description']); ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- Pagination -->
    <nav aria-label="Gallery page navigation">
        <ul class="pagination justify-content-center">
            <?php
            $count_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM gallery");
            $count_row = mysqli_fetch_assoc($count_result);
            $total_records = $count_row['total'];
            $total_pages = ceil($total_records / $limit);

            for ($i = 1; $i <= $total_pages; $i++) {
                $active = ($i == $page) ? "active" : "";
                echo "<li class='page-item $active'><a class='page-link' href='photos.php?page=$i'>$i</a></li>";
            }
            ?>
        </ul>
    </nav>
</div>

<!-- Footer -->
<footer id="footer" class="section">

			<!-- container -->
			<div class="container">

				<!-- row -->
				<div class="row">

					<!-- footer logo -->
					<div class="col-md-6">
						<div class="footer-logo">
							<a class="logo" href="index.html">
								<img src="logo.jpg" alt="logo">
							</a>
						</div>
					</div>
					<!-- footer logo -->

					<!-- footer nav -->
					<div class="col-md-6">
					 
						</ul>
					</div>
					<!-- /footer nav -->

				</div>
				<!-- /row -->

				<!-- row -->
				<div id="bottom-footer" class="row">

					<!-- social -->
					<div class="col-md-4 col-md-push-8">
						<ul class="footer-social">
							<li><a href="#" class="facebook"><i class="fa fa-facebook"></i></a></li>
							<li><a href="#" class="twitter"><i class="fa fa-twitter"></i></a></li>
							<li><a href="#" class="google-plus"><i class="fa fa-google-plus"></i></a></li>
							<li><a href="#" class="instagram"><i class="fa fa-instagram"></i></a></li>
							<li><a href="#" class="youtube"><i class="fa fa-youtube"></i></a></li>
							<li><a href="#" class="linkedin"><i class="fa fa-linkedin"></i></a></li>
						</ul>
					</div>
					<!-- /social -->

					<!-- copyright -->
					<div class="col-md-8 col-md-pull-4">
						<div class="footer-copyright">
							<span>&copy; Copyright 2025. All Rights Reserved. | KLE's BCA COLLEGE </span>
						</div>
					</div>
					<!-- /copyright -->

				</div>
				<!-- row -->

			</div>
			<!-- /container -->

		</footer>
<!-- /Footer -->

<!-- preloader -->
<div id='preloader'><div class='preloader'></div></div>

<!-- jQuery Plugins -->
<script type="text/javascript" src="js/jquery.min.js"></script>
<script type="text/javascript" src="js/bootstrap.min.js"></script>
<script type="text/javascript" src="js/main.js"></script>
</body>
</html>
