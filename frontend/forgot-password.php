<?php include("../backend/config/config.php"); ?>

<!doctype html>
<html lang="en">
<!--begin::Head-->


<!-- CSS here -->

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


    <!-- Scroll-top-end-->
    <!-- main-area -->
    <main>
        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/dashboard.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">Recover Account
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Recover Account
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100 ">
                <div class="col-4">

                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                            aria-labelledby="pills-home-tab">

                            <section class=" bg-body-secondary ">

                                <div class="mask d-flex align-items-center justify-content-center gradient-custom-3">
                                    <div class="container py-5">

                                        <div class="row justify-content-center">
                                            <div class="col-md-12">

                                                <div class="card shadow" style="border-radius:15px;">
                                                    <div class="card-body p-4">


                                                        <p class="login-box-msg">You forget your password? Here you can
                                                            easily retrieve a new password.</p>
                                                        <form action="../backend/user-forgot-password.php" method="post"
                                                            autocomplete="off">
                                                            <div class="input-group mb-3">
                                                                <input type="email" name="email" class="form-control"
                                                                    placeholder="Email" required />
                                                                <div class="input-group-text">
                                                                    <span class="bi bi-envelope"></span>
                                                                </div>
                                                            </div>

                                                            <!-- ✅ Button neeche -->
                                                            <div class="d-grid gap-2 mb-2">
                                                                <button type="submit" class="btn btn-primary"
                                                                    name="send_otp">Verify Email</button>
                                                            </div>

                                                            <!-- ✅ Login button ke neeche -->
                                                            <div class="text-center">
                                                                <a href="login.php"
                                                                    style="text-decoration: none;">Login</a>
                                                            </div>


                                                        </form>
                                                        <!-- login-card-body -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </section>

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