<?php include("../backend/config/config.php"); ?>

<!doctype html>
<html lang="en">
<!--begin::Head-->


<!-- CSS here -->

<head>
    <title> Verify otp</title>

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
    



    <main>
        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/dashboard.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">OTP Verification
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">OTP Verification
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container" style="padding-top:220px; padding-bottom:220px;">
            <div class="row justify-content-center align-items-center" style="border-radius:15px;">

                <div class="col-md-4">

                    <div class="card shadow-lg border-0 rounded-4">

                        <div class="card-body p-4">

                            <p class="text-center mb-4 fw-semibold">
                                Verify your OTP
                            </p>

                            <form action="../backend/user-forgot-password.php" method="post">

                                <input type="hidden" name="email" value="<?php echo $_GET['email']; ?>">

                                <div class="input-group mb-3">
                                    <input type="text" name="otp" class="form-control form-control-lg"
                                        placeholder="Enter OTP" required>
                                </div>

                                <button class="btn btn-danger w-100 btn-lg" name="verify-otp">
                                    Verify OTP
                                </button>

                                <div class="text-center mt-3">
                                    <a href="login.php">sign-in</a>
                                </div>

                            </form>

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

</html>

</html>