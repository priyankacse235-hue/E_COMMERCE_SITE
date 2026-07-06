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
                            <h2 class="title">Shipping & Returns</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Shipping Information</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-12">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-body p-5">

                        <!-- Heading -->
                        <div class="text-center mb-5">
                            <h1 class="fw-bold text-primary">
                                Shipping & Returns
                            </h1>

                            <p class="text-muted">
                                Information about delivery, returns and refunds.
                            </p>
                        </div>

                        <!-- Shipping -->
                        <div class="card mb-4 border-0 bg-primary-subtle">

                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    <div class="bg-primary text-white rounded-circle p-3 me-3">
                                        <i class="bi bi-truck fs-4"></i>
                                    </div>

                                    <h3 class="mb-0 fw-bold">
                                        Shipping Policy
                                    </h3>

                                </div>

                                <p class="text-secondary mb-2">
                                    We deliver products across India with secure and fast shipping services.
                                </p>

                                <p class="text-secondary mb-2">
                                    Orders are processed within 1-2 business days and usually delivered within 5-7 working days.
                                </p>

                                <p class="text-secondary mb-0">
                                    Shipping charges may vary depending on order value and delivery location.
                                </p>

                            </div>

                        </div>

                        <!-- Returns -->
                        <div class="card mb-4 border-0 bg-success-subtle">

                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    <div class="bg-success text-white rounded-circle p-3 me-3">
                                        <i class="bi bi-arrow-repeat fs-4"></i>
                                    </div>

                                    <h3 class="mb-0 fw-bold">
                                        Return Policy
                                    </h3>

                                </div>

                                <p class="text-secondary mb-2">
                                    Customers can request a return within 7 days after delivery.
                                </p>

                                <p class="text-secondary mb-2">
                                    Products must be unused and returned in original packaging.
                                </p>

                                <p class="text-secondary mb-0">
                                    Wrong or damaged products are eligible for replacement or refund.
                                </p>

                            </div>

                        </div>

                        <!-- Refund -->
                        <div class="card mb-4 border-0 bg-danger-subtle">

                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    <div class="bg-danger text-white rounded-circle p-3 me-3">
                                        <i class="bi bi-cash-stack fs-4"></i>
                                    </div>

                                    <h3 class="mb-0 fw-bold">
                                        Refund Policy
                                    </h3>

                                </div>

                                <p class="text-secondary mb-2">
                                    Refunds are processed after product inspection.
                                </p>

                                <p class="text-secondary mb-0">
                                    Amount will be credited within 5-7 business days to the original payment method.
                                </p>

                            </div>

                        </div>

                        <!-- Support -->
                        <div class="alert alert-info border-0 rounded-3 mb-0">

                            <div class="d-flex align-items-center">

                                <i class="bi bi-headset fs-3 me-3"></i>

                                <div>
                                    <h5 class="mb-1 fw-bold">
                                        Need Help?
                                    </h5>

                                    <p class="mb-0">
                                        Contact our support team for any shipping or return related queries.
                                    </p>
                                </div>

                            </div>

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
