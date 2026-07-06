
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
        <main >

 <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/dashboard.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">Password Recovery
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Password Recovery
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <div class="container" style="margin-top:200px; margin-bottom:80px;">
        <div class="row justify-content-center">
            
            <div class="col-md-4">

                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">

                        <p class="login-box-msg text-center fw-semibold mb-4">
                            Reset your password
                        </p>

                        <!-- ✅ MESSAGE -->
                        <?php
                        if(isset($_SESSION['error'])){
                            echo "<p class='text-danger text-center'>".$_SESSION['error']."</p>";
                            unset($_SESSION['error']);
                        }
                        ?>

                        <form action="../backend/user-reset-password.php" method="post">

                            <!-- hidden email -->
                            <input type="hidden" name="email" value="<?php echo $_GET['email']; ?>">

                            <!-- new password -->
                            <div class="mb-3">
                                <input type="password" name="new_password"
                                    class="form-control form-control-lg"
                                    placeholder="New Password" required>
                            </div>

                            <!-- confirm password -->
                            <div class="mb-3">
                                <input type="password" name="confirm_password"
                                    class="form-control form-control-lg"
                                    placeholder="Confirm Password" required>
                            </div>

                            <!-- button -->
                            <div class="d-grid gap-2 mb-2">
                                <button type="submit" class="btn btn-danger btn-lg"
                                    name="reset-password">
                                    Reset Password
                                </button>
                            </div>

                            <!-- login link -->
                            <div class="text-center mt-3">
                                <a href="login.php" class="text-decoration-none text-dark">
                                    Back to Login
                                </a>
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
