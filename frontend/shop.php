<?php include("../backend/config/config.php"); 

// category filter


$limit = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

$query = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT $start, $limit");
$query->execute();
$products = $query->fetchAll(); // ✅ ADD THIS
// TOTAL RECORDS

$totalQuery = $conn->query("SELECT COUNT(*) as total FROM products");

$totalRow = $totalQuery->fetch();

$totalProducts = $totalRow['total'];

$totalPages = ceil($totalProducts / $limit);


/* LATEST PRODUCTS */
$latestQuery = $conn->prepare("
    SELECT * 
    FROM products 
    ORDER BY id DESC 
    LIMIT 5
");

$latestQuery->execute();

$latestProducts = $latestQuery->fetchAll(PDO::FETCH_ASSOC);
 ?>

<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
    .toast-success {
        background-color: #51A351 !important;
    }

    .toast-error {
        background-color: #BD362F !important;
    }
    </style>
    <title> shop page</title>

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
        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/shope.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">Our Shop</h2>
                            <nav>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Our Shop</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- shop-area -->
        <section style="margin-top:-40px;">
            <div class="container-fluid px-4">
                <div class="shop-inner-wrap ">
                    <div class="row">

                        <!-- LEFT SIDE (PRODUCTS) -->
                        <div class="col-xl-9 col-lg-8">

                            <!-- top -->
                            <div class="shop-top-wrap">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <div class="shop-showing-result">
                                            <p>
                                                <?php
                                             $countQuery = $conn->prepare("SELECT COUNT(*) as total FROM products");
                                             $countQuery->execute();
                                             $total = $countQuery->fetch()['total'];
                                             ?>
                                                Showing <?php echo $total; ?> results
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- PRODUCTS GRID -->
                            <div class="shop-item-wrap">
                                <div class="row">

                                    <?php
                                 $query = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT $start, $limit");
                                 $query->execute();
                                $productList = $query->fetchAll();

                                foreach ($productList as $product) {
                                    
                                      $catQuery = $conn->prepare("SELECT name FROM category WHERE id = ?");
                                     $catQuery->execute([$product['category_id']]);
                                     $category = $catQuery->fetch(); ?>

                                    <div class="col-xl-4 col-md-6 col-sm-6 mb-4">
                                        <div class="product-item-three inner-product-item">
                                            <div class="product-thumb-three position-relative">

                                                <span class="batch">
                                                    New <i class="fas fa-star"></i>
                                                </span>


                                                <!-- <div class="d-flex align-items-center justify-content-center bg-white"> -->
                                                    <div class="ratio ratio-1x1 bg-white">
                                                    <a href="product-details.php?id=<?= $product['id'] ?>"
                                                        class="w-100 text-center">

                                                        <!-- <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?php echo $product['image']; ?>"
                                                            class="img-fluid w-100 h-100 object-fit-contain"
                                                            style="width:100%; max-width:500px; height:500px; object-fit:cover; margin:auto; display:block;"
                                                             alt=""> -->
                                                              <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?php echo $product['image']; ?>"
             class="w-100 h-100 object-fit-cover"
             alt="">
                                                    </a>
                                                </div>
                                            </div>


                                            <div class="product-content-three">
                                                <div class="mt-3"></div>

                                                <a href="#" class="tag"><?php echo $category['name']; ?></a>

                                                <h2 class="title">
                                                    <a href="product-details.php?id=<?php echo $product['id']; ?>">
                                                        <?php echo $product['name']; ?>
                                                    </a>
                                                </h2>

                                                <h2 class="price">₹ <?php echo $product['price']; ?></h2>

                                                <div class="product-cart-wrap">
                                                    <form action="#">
                                                        <div class="cart-plus-minus">
                                                            <input type="text" value="1">
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="product-shape-two">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 303 445">
                                                    <path
                                                        d="M319,3802H602c5.523,0,10,5.24,10,11.71l-10,421.58c0,6.47-4.477,11.71-10,11.71H329c-5.523,0-10-5.24-10-11.71l-10-421.58C309,3807.24,313.477,3802,319,3802Z"
                                                        transform="translate(-309 -3802)" />
                                                </svg>
                                            </div>

                                        </div>
                                    </div>

                                    <?php } ?>

                                </div>

                            </div>
                            <!-- <div class="col-xl-3 col-lg-4"> -->
                        


                    <ul class="pagination mt-3 justify-content-center">
                        <!-- Previous -->
                        <li class="page-item  <?= ($page <= 1)? 'disable' : '' ?>">
                            <a class="page-link" href="shop.php?page=<?= $page - 1 ?>">Previous</a>
                        </li>

                        <!-- Page Numbers -->
                        <?php for($i = 1; $i <= $totalPages; $i++){ ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="shop.php?page=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                        <?php } ?>

                        <!-- Next -->
                        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?> ">
                            <a class="page-link" href="shop.php?page=<?= $page+1 ?>">Next</a>
                        </li>
                    </ul>

                </div>


                <!-- RIGHT SIDEBAR -->
                <div class="col-xl-3 col-lg-4">
                    <div class="shop-sidebar">



                        <div class="shop-widget">
                            <h4 class="sw-title">Latest Products</h4>
                            <div class="latest-products-wrap">

                                <?php foreach($latestProducts as $product){ ?>
                                <div class="lp-item">
                                    <div class="lp-thumb">

                                        <a href="product-details.php?id=<?php echo $product['id']; ?>">
                                            <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?php echo $product['image']; ?>"
                                                style="width:92px; height:89px; object-fit:cover;" alt="">
                                        </a>
                                    </div>
                                    <div class="lp-content">
                                        <h4 class="title">
                                            <a href="shop-details.php?id=<?= $product['id'] ?>">
                                                <?= $product['name'] ?>
                                            </a>
                                        </h4>
                                        <span class="price">₹<?= $product['price'] ?></span>
                                    </div>
                                </div>
                                <?php } ?>

                            </div>
                        </div>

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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <?php if(isset($_SESSION['success'])){ ?>

    <script>
    toastr.success("<?= $_SESSION['success']; ?>");
    </script>

    <?php
unset($_SESSION['success']);
}
?>


    <?php if(isset($_SESSION['error'])){ ?>

    <script>
    toastr.error("<?= $_SESSION['error']; ?>");
    </script>

    <?php
unset($_SESSION['error']);
}
?>

</body>

<!-- Mirrored from themegenix.net/html/bemet/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 20 May 2025 13:17:26 GMT -->

</html> abhi v img jo pale se bdi thi jinki hight jyada thii vo kam nahi hui sab image ki saize fix honi chahiye chahe kisi v size ki img ho card k ander hi ho 