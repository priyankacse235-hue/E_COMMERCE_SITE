<?php include("../backend/config/config.php");
if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = $_GET['id'];

$query = $conn->prepare("
    SELECT * FROM blogs 
    WHERE id = ?
");

$query->execute([$id]);

$blog = $query->fetch(PDO::FETCH_ASSOC);

if(!$blog){
    header("Location:index.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <title> index page</title>

    <?php include("common/library.php"); ?>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/odometer.css">
    <link rel="stylesheet" href="assets/css/jquery-ui.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>



<!--end::Head-->
<!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <?php include("common/header.php"); ?>


    <!-- main-area -->
    <main>

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/blog.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">About us</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">about us</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container py-5">

            <div class="row justify-content-center">

                <div class="col-lg-10">

                    <div class="card border-0 shadow-sm">

                        <!-- Blog Image -->
                        <img src="<?= BACKEND_BASE_URL ?>assets/images/<?= $blog['image']; ?>" class="card-img-top"
                            style="height:450px; object-fit:contain; background:#f8f9fa;" alt="">

                        <div class="card-body p-4">

                            <!-- Meta -->
                            <div class="d-flex align-items-center gap-4 mb-3 text-secondary">

                                <div>
                                    <i class="fas fa-user text-danger"></i>
                                Drx Shubham
                                </div>

                                <div>
                                    <i class="fas fa-calendar-alt text-danger"></i>
                                    <?= date('d M Y', strtotime($blog['created_at'])); ?>
                                </div>

                            </div>

                            <!-- Title -->
                            <h1 class="fw-bold mb-4">
                                <?= $blog['title']; ?>
                            </h1>

                            <!-- Short Description -->
                            <h5 class="text-secondary mb-4">
                                <?= $blog['short_description']; ?>
                            </h5>

                            <!-- Content -->
                            <div class="lh-lg fs-5">
                                <?= nl2br($blog['content']); ?>
                            </div>

                            <!-- Back Button -->
                            <div class="mt-5">
                                <a href="index.php" class="btn btn-danger">
                                    <i class="fas fa-arrow-left me-1"></i>
                                    Back to Home
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </main>

    <!-- main-area-end -->
    <?php include("common/footer.php"); ?>
    <!-- JS here -->
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="assets/js/jquery.countdown.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/jquery.odometer.min.js"></script>
    <script src="assets/js/jquery.appear.js"></script>
    <script src="assets/js/tween-max.min.js"></script>
    <script src="assets/js/slick.min.js"></script>
    <script src="assets/js/slick-animation.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>
    <script src="assets/js/ajax-form.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

<!-- Mirrored from themegenix.net/html/bemet/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 20 May 2025 13:17:26 GMT -->

</html>