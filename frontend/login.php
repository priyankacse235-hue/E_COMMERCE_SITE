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
        <!-- breadcrumb-area -->
        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/dashboard.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">Account Login
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Account Login
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb-area-end -->


        <section class="py-5 bg-light banner-area banner-bg tg-motion-effects">

            <div class="container">
                <div class="row justify-content-center align-items-center min-vh-100">

                    <div class="col-md-5">

                        <!-- Card -->
                        <div class="card shadow-lg border-0 rounded-4">

                            <!-- Tabs -->
                            <div class="card-header bg-white border-0 p-0">
                                <ul class="nav nav-pills nav-fill" id="authTab" role="tablist">

                                    <li class="nav-item">
                                        <button class="nav-link active rounded-0 rounded-top-4" data-bs-toggle="pill"
                                            data-bs-target="#login" type="button">
                                            Login
                                        </button>


                                    </li>

                                    <li class="nav-item">
                                        <button class="nav-link  rounded-0 rounded-top-4" data-bs-toggle="pill"
                                            data-bs-target="#register" type="button">
                                            Register
                                        </button>



                                    </li>

                                </ul>
                            </div>

                            <!-- Body -->
                            <div class="card-body p-4">

                                <div class="tab-content">

                                    <!-- LOGIN -->
                                    <div class="tab-pane fade show active" id="login">

                                        <h5 class="text-center mb-4">Welcome Back</h5>

                                        <form action="../backend/user-login.php" method="post">

                                            <div class="mb-3">
                                                <input type="email" name="email" class="form-control form-control-lg"
                                                    placeholder="Email">
                                            </div>

                                            <div class="mb-3">
                                                <input type="password" name="password"
                                                    class="form-control form-control-lg" placeholder="Password">
                                            </div>

                                           
                                            <button
                                                class="btn btn-primary w-100 py-2 d-flex justify-content-center align-items-center"
                                                name="login-submit">
                                                Sign In
                                            </button>

                                            <div class="text-center mt-3">
                                                <a href="forgot-password.php" class="text-decoration-none">
                                                    Forgot Password?
                                                </a>
                                            </div>
                                            <div class="text-center mt-3">
                                                <a href="logout.php" class="text-decoration-none">
                                                    Logout
                                                </a>
                                            </div>

                                        </form>
                                    </div>

                                    <!-- REGISTER -->
                                    <div class="tab-pane fade" id="register">

                                        <h5 class="text-center mb-4">Create Account</h5>

                                        <form action="../backend/user-register.php" method="post">

                                            <div class="mb-3">
                                                <input type="text" name="name" class="form-control form-control-lg"
                                                    placeholder="Full Name">
                                            </div>

                                            <div class="mb-3">
                                                <input type="email" name="email" class="form-control form-control-lg"
                                                    placeholder="Email">
                                            </div>

                                            <div class="mb-3">
                                                <input type="password" name="password"
                                                    class="form-control form-control-lg" placeholder="Password">
                                            </div>

                                            <div class="mb-3">
                                                <input type="password" name="repeat_password"
                                                    class="form-control form-control-lg" placeholder="Confirm Password">
                                            </div>

                                            <button class="btn btn-success w-100 py-2" name="register">
                                                Create Account
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>
                        </div>
                        <!-- Card End -->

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


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<?php if(isset($_SESSION['success'])){ ?>
<script>
toastr.success("<?php echo $_SESSION['success'];?>");
</script>
<?php 
        unset($_SESSION['success']);
        } 
        if(isset($_SESSION['error'])){
    ?>
<script>
toastr.error("<?php echo $_SESSION['error'];?>");
</script>
<?php unset($_SESSION['error']);} ?>


</html>