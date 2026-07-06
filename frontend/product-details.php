<?php
include("../backend/config/config.php");
 


if(isset($_GET['id'])){
    $id = $_GET['id'];

    
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if(!$product){
        echo "Product not found";
        exit;
    }

}else{
    echo "Invalid request";
    exit;
}

 
?>


<!doctype html>
<html lang="en">
<!--begin::Head-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
.toast-success {
    background-color: #51A351 !important;
}

.toast-error {
    background-color: #BD362F !important;
}
</style>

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


    <main>

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/order.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">Shop Details</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Shop Details</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>e
        <!-- breadcrumb-area-end -->

        <!-- shop-details-area -->
        <section class="shop-details-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="shop-details-images-wrap">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane show active" id="itemOne-tab-pane" role="tabpanel"
                                    aria-labelledby="itemOne-tab" tabindex="0">
                                    <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?php echo $product['image']; ?>"
                                        style="width:234%; height:552px; object-fit:contain;" alt=""
                                        class="popup-image">


                                </div>
                                <div class="tab-pane" id="itemTwo-tab-pane" role="tabpanel"
                                    aria-labelledby="itemTwo-tab" tabindex="0">
                                    <a href="assets/img/product/shop_details02.jpg" class="popup-image">
                                        <img src="assets/img/product/shop_details02.jpg" alt="">
                                    </a>
                                </div>
                                <div class="tab-pane" id="itemThree-tab-pane" role="tabpanel"
                                    aria-labelledby="itemThree-tab" tabindex="0">
                                    <a href="assets/img/product/shop_details03.jpg" class="popup-image">
                                        <img src="assets/img/product/shop_details03.jpg" alt="">
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="shop-details-content">
                            <h2 class="title"><?php echo $product['name']; ?></h2>


                            <h3 class="price">₹<?php echo $product['price']; ?><span>- In stock</span></h3>
                            <h3 style="text-decoration: line-through; color: #999; font-size:16px;">
                                MRP:₹<?php echo $product['mrp']; ?>
                            </h3>
                            <p><?php echo $product['short_description']; ?></p>


                            <!-- <a href="#" class="buy-btn">Buy it now</a> -->
                            <div style="display:flex; gap:15px; margin-top:20px;">

                                <!-- Buy Now Button -->
                                <!-- <a href="check-out.php" class="buy-btn" style="flex:1; text-align:center;">
                                    Buy it now
                                </a> -->
<a href="check-out.php?buy_now=<?= $product['id']; ?>" 
   class="buy-btn" 
   style="flex:1; text-align:center;">

    Buy it now

</a>
                                <!-- Add To Cart Button -->

                                <a href="add-to-cart.php?id=<?= $product['id']; ?>" class="buy-btn"
                                    style="flex:1; text-align:center; background:#fff; color:#000; border:2px solid #000;"
                                    onmouseover="this.style.borderColor='red';this.style.color='red'"
                                    onmouseout="this.style.borderColor='black';this.style.color='black'">

                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </a>


                            </div>
                            <div class="sd-sku">
                                <?php $catQuery = $conn->prepare("SELECT name FROM brand WHERE id = ?");
                                     $catQuery->execute([$product['brand_id']]);
                                     $brand = $catQuery->fetch(); ?>
                                <ul class="list-wrap">
                                    <a href="#">Brand:</a>
                                    <span class="title"><?php echo $brand['name']; ?></span>
                                </ul>
                            </div>
                            <div class="sd-category">
                                <?php
                                     $catQuery = $conn->prepare("SELECT name FROM category WHERE id = ?");
                                     $catQuery->execute([$product['category_id']]);
                                     $category = $catQuery->fetch(); ?>

                                <ul class="list-wrap">
                                    <li><a href="#">Catrgory:</a></li>
                                </ul>
                                <span class="title"><?php echo $category['name']; ?></span>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="product-desc-wrap">
                            <ul class="nav nav-tabs" id="descriptionTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                                        data-bs-target="#description-tab-pane" type="button" role="tab"
                                        aria-controls="description-tab-pane" aria-selected="true">Description</button>
                                </li>

                            </ul>
                            <div class="tab-content" id="descriptionTabContent">
                                <div class="tab-pane fade show active" id="description-tab-pane" role="tabpanel"
                                    aria-labelledby="description-tab" tabindex="0">
                                    <div class="product-description-content">
                                        <p><?php echo $product['long_description']; ?></p>
                                        </p>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- shop-details-area-end -->
        <?php
$relatedStmt = $conn->prepare("
    SELECT * 
    FROM products 
    WHERE category_id = ? 
    AND id != ? 
   
");

$relatedStmt->execute([$product['category_id'], $product['id']]);
$relatedProducts = $relatedStmt->fetchAll();

?>
        <!-- product-area -->
        <section class="related-product-area pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-50">
                            <span class="sub-title">Balaji Medical Shop</span>
                            <h2 class="title">Related Products</h2>
                            <div class="title-shape" data-background="assets/img/images/title_shape.png"></div>
                        </div>
                    </div>
                </div>
                <div class="product-item-wrap-three ">


                    <div class="row justify-content-center rp-active">


                        <?php foreach($relatedProducts as $rp){ ?>

                        <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
                            <div class="product-item-three inner-product-item">

                                <div class="product-thumb-three position-relative">

                                    <span class="batch">
                                        New <i class="fas fa-star"></i>
                                    </span>


                                    <div
                                        class="position-relative bg-white d-flex justify-content-center align-items-center">

                                        <a href="product-details.php?id=<?= $rp['id'] ?>" class="w-100 text-center">

                                            <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?= $rp['image']; ?>" style="max-width:100%;
                   max-height:230px;
                   width:auto;
                   height:auto;
                   object-fit:contain;
                   display:block;
                   margin:auto;" alt="">
                                        </a>


                                    </div>
                                </div>

                                <div class="product-content-three mt-3">

                                    <a href="shop.php" class="tag"><?php echo $category['name']; ?></a>
                                    <h2 class="title"><a href="product-details.php"><?php echo $rp['name']; ?></a>
                                    </h2>
                                    <h2 class="price">₹<?php echo $rp['price']; ?></h2>
                                    <h3><span
                                            style="text-decoration: line-through; color:#999; font-size:16px; margin-left:8px;">
                                            MRP:₹<?php echo $rp['mrp']; ?>
                                        </span></h3>
                                    <div class="product-cart-wrap">
                                        <form action="#">
                                            <div class="cart-plus-minus">
                                                <input type="text" value="1">
                                            </div>
                                        </form>
                                    </div>

                                </div>
                                <div class="product-shape-two">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 303 445"
                                        preserveAspectRatio="none">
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

            </div>

        </section>
        <!-- product-area-end -->

    </main>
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


</body>

</html>