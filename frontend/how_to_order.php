<?php include("../backend/config/config.php");

?>

<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <title> index page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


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
        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/order.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title"> How To Order</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page"> Ordering Guide</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <div class="container-fluid py-5">

    <div class="row">
        <div class="col-12">

            <div class="card shadow border-0 rounded-4 w-100">

                <div class="card-body p-5">

                    <!-- Heading -->
                    <div class="text-center mb-5">
                        <h1 class="fw-bold text-primary">How To Order</h1>
                        <p class="text-muted">Simple steps to place your order</p>
                    </div>

                    <!-- Step 1 -->
                    <div class="card mb-4 border-0 bg-primary-subtle">
                        <div class="card-body d-flex align-items-start">

                            <div class="bg-primary text-white rounded-circle p-3 me-3">
                                <i class="bi bi-search fs-4"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold">Step 1: Choose Product</h4>
                                <p class="text-secondary mb-0">
                                    Go to shop page and select your favorite product.
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="card mb-4 border-0 bg-success-subtle">
                        <div class="card-body d-flex align-items-start">

                            <div class="bg-success text-white rounded-circle p-3 me-3">
                                <i class="bi bi-cart-plus fs-4"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold">Step 2: Add to Cart</h4>
                                <p class="text-secondary mb-0">
                                    Click on Add to Cart button and review your items.
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="card mb-4 border-0 bg-warning-subtle">
                        <div class="card-body d-flex align-items-start">

                            <div class="bg-warning text-dark rounded-circle p-3 me-3">
                                <i class="bi bi-credit-card fs-4"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold">Step 3: Checkout</h4>
                                <p class="text-secondary mb-0">
                                    Fill your address and complete payment process.
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="card mb-4 border-0 bg-danger-subtle">
                        <div class="card-body d-flex align-items-start">

                            <div class="bg-danger text-white rounded-circle p-3 me-3">
                                <i class="bi bi-truck fs-4"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold">Step 4: Delivery</h4>
                                <p class="text-secondary mb-0">
                                    We will deliver your order within 5-7 working days.
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Note -->
                    <div class="alert alert-info border-0 rounded-3 mt-4">
                        <i class="bi bi-info-circle me-2"></i>
                        If you face any issue, contact our support team anytime.
                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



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

</html>
