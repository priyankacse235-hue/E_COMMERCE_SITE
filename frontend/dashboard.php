<?php include("../backend/config/config.php"); 

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit; 
}


$user_id = $_SESSION['user_id'];

/* TOTAL ORDERS */
$total_query = $conn->prepare("
    SELECT COUNT(*) 
    FROM orders
    WHERE user_id = ?
");

$total_query->execute([$user_id]);

$total_orders = $total_query->fetchColumn();


/* PENDING ORDERS */
$pending_query = $conn->prepare("
    SELECT COUNT(*) 
    FROM orders
    WHERE user_id = ? 
    AND order_status = 'Pending'
");

$pending_query->execute([$user_id]);

$pending_orders = $pending_query->fetchColumn();


/* DELIVERED ORDERS */
$delivered_query = $conn->prepare("
    SELECT COUNT(*) 
    FROM orders
    WHERE user_id = ? 
    AND order_status = 'Delivered'
");

$delivered_query->execute([$user_id]);

$delivered_orders = $delivered_query->fetchColumn();


/* CANCELLED ORDERS */
$cancelled_query = $conn->prepare("
    SELECT COUNT(*) 
    FROM orders
    WHERE user_id = ? 
    AND order_status = 'Cancelled'
");

$cancelled_query->execute([$user_id]);

$cancelled_orders = $cancelled_query->fetchColumn();

?>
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






    <!--end::Head-->
    <!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <?php include("common/header.php"); ?>
    <main>

        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/dashboard.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">My Account
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">My Account
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php include("common/sidebar.php"); ?>



        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />




        </head>


        <div class="container-fluid py-4">
            <div class="row g-3">

                <!-- Total Orders -->
                <div class="col-6 col-lg-3">
                    <div class="dashboard-card bg-primary text-white">

                        <div>
                            <a href="orders.php">
                                <h2><?= $total_orders; ?></h2>
                                <p>Total Orders</p>
                            </a>
                        </div>

                        <div class="icon">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>

                    </div>
                </div>

                <!-- Pending Orders -->
                <div class="col-6 col-lg-3">
                    <div class="dashboard-card bg-success text-white">

                        <div>
                            <a href="orders.php">
                                <h2><?= $pending_orders; ?></h2>
                                <p>Pending Orders</p>
                            </a>
                        </div>

                        <div class="icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>

                    </div>
                </div>

                <!-- Delivered Orders -->
                <div class="col-6 col-lg-3">
                    <div class="dashboard-card bg-warning text-dark">

                        <div>
                            <a href="orders.php">
                                <h2><?= $delivered_orders; ?></h2>
                                <p>Delivered Orders</p>
                            </a>
                        </div>

                        <div class="icon">
                            <i class="fa-solid fa-box"></i>
                        </div>

                    </div>
                </div>

                <!-- Cancelled Orders -->
                <div class="col-6 col-lg-3">
                    <div class="dashboard-card bg-danger text-white">

                        <div>
                            <a href="orders.php">
                                <h2><?= $cancelled_orders; ?></h2>
                                <p>Cancelled Orders</p>
                            </a>
                        </div>

                        <div class="icon">
                            <i class="fa-solid fa-ban"></i>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <style>
        .dashboard-card {
            width: 100%;
            height: 130px;
            border-radius: 14px;
            padding: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transition: 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .dashboard-card h2 {
            margin: 0;
            font-size: 30px;
            font-weight: bold;
        }

        .dashboard-card p {
            margin: 0;
            font-size: 14px;
            color: white;
        }

        .dashboard-card .icon {
            font-size: 40px;
            opacity: 0.3;
        }

        /* ================= MOBILE ================= */

        @media (max-width: 768px) {

            .dashboard-card {
                height: 105px;
                padding: 14px;
            }

            .dashboard-card h2 {
                font-size: 22px;
            }

            .dashboard-card p {
                font-size: 12px;
            }

            .dashboard-card .icon {
                font-size: 26px;
            }

        }
        </style>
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


<!-- Mirrored from themegenix.net/html/bemet/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 20 May 2025 13:17:26 GMT -->