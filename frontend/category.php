<?php include("../backend/config/config.php"); 

/* =========================
   CATEGORY FILTER
========================= */
$category_id = $_GET['id'] ?? null;



/* =========================
   PRODUCT QUERY
========================= */
if($category_id){

    $query = $conn->prepare("
        SELECT * FROM products 
        WHERE category_id = $category_id 
        ORDER BY id DESC
    ");

}else{

    $query = $conn->prepare("
        SELECT * FROM products 
        ORDER BY id DESC
    ");
}

$query->execute();
$productList = $query->fetchAll();

/* =========================
   COUNT QUERY
========================= */
if($category_id){

    $countQuery = $conn->prepare("
        SELECT COUNT(*) as total 
        FROM products 
        WHERE category_id = $category_id
    ");

    $countQuery->execute();
    $total = $countQuery->fetch()['total'];

}else{

    $countQuery = $conn->query("
        SELECT COUNT(*) as total 
        FROM products
    ");

    $total = $countQuery->fetch()['total'];
}



if($category_id){

    $latestQuery = $conn->prepare("
        SELECT * FROM products 
        WHERE category_id = $category_id
        ORDER BY created DESC 
        LIMIT 5
    ");

}else{

    $latestQuery = $conn->prepare("
        SELECT * FROM products 
        ORDER BY created DESC 
        LIMIT 5
    ");
}

$latestQuery->execute();
$latestProducts = $latestQuery->fetchAll();

?>

<!doctype html>
<html lang="en">

<head>
    <title>index page</title>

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


<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<?php include("common/header.php"); ?>

<main>

<!-- ================= BREADCRUMB ================= -->
 <section class="breadcrumb-area tg-motion-effects breadcrumb-bg"
style="background-image: url('assets/img/bg/shope.png'); background-size: cover; background-position: center;">        
  <div class="container">
        <div class="breadcrumb-content">
            <h2 class="title">Our Shop</h2>
        </div>
    </div>
</section>

<!-- ================= SHOP AREA ================= -->
<section class="shop-area shop-bg" data-background="assets/img/bg/shop_bg.jpg">
    <div class="container custom-container-five">
        <div class="shop-inner-wrap">
            <div class="row">

                <!-- LEFT SIDE -->
                <div class="col-xl-9 col-lg-8">

                    <!-- TOP -->
                    <div class="shop-top-wrap">
                        <p>Showing <?php echo $total; ?> results</p>
                    </div>

                    <!-- PRODUCTS -->
                    <div class="shop-item-wrap">
                        <div class="row">

                            <?php foreach($productList as $product){ ?>

                            <?php
                                $catQuery = $conn->prepare("SELECT name FROM category WHERE id = ?");
                                $catQuery->execute([$product['category_id']]);
                                $category = $catQuery->fetch();
                            ?>

                           
                                    <!-- <div class="col-xl-4 col-md-6 col-sm-6 mb-4">
                                        <div class="product-item-three inner-product-item">
                                            <div class="product-thumb-three position-relative">

                                                <span class="batch">
                                                    New <i class="fas fa-star"></i>
                                                </span>


                                                <div class="d-flex align-items-center justify-content-center bg-white">
                                                    <a href="product-details.php?id=<?= $product['id'] ?>"
                                                        class="w-100 text-center">

                                                        <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?php echo $product['image']; ?>"
                                                            class="img-fluid w-100 h-100 object-fit-contain"
                                                            style="width:100%; max-width:500px; height:500px; object-fit:cover; margin:auto; display:block;"
                                                             alt="">
                                                    </a>
                                                </div>
                                            </div>


                                    <div class="product-content-three">

                                        <a href="#" class="tag">
                                            <?= $category['name']; ?>
                                        </a>

                                        <h2 class="title">
                                            <?= $product['name']; ?>
                                        </h2>

                                        <h2 class="price">
                                            ₹ <?= $product['price']; ?>
                                        </h2>

                                    </div>

                                </div>

                            </div> -->
                            <div class="col-xl-4 col-md-6 col-sm-6 mb-4">
    <div class="product-item-three inner-product-item">

        <div class="product-thumb-three position-relative">

            <span class="batch">
                New <i class="fas fa-star"></i>
            </span>

            <div class="d-flex align-items-center justify-content-center bg-white">
                <a href="product-details.php?id=<?= $product['id'] ?>"
                    class="w-100 text-center">

                    <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?php echo $product['image']; ?>"
                        class="img-fluid w-100 h-100 object-fit-contain"
                        style="width:100%; max-width:500px; height:500px; object-fit:cover; margin:auto; display:block;"
                        alt="">
                </a>
            </div>

        </div>

        <div class="product-content-three">

            <a href="#" class="tag">
                <?= $category['name']; ?>
            </a>

            <h2 class="title">
                <?= $product['name']; ?>
            </h2>

            <h2 class="price">
                ₹ <?= $product['price']; ?>
            </h2>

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

                </div>

                <!-- RIGHT SIDE -->
                <div class="col-xl-3 col-lg-4">

                    <div class="shop-widget">
                        <h4 class="sw-title">Latest Products</h4>

                        <div class="latest-products-wrap">

                            <?php foreach($latestProducts as $product){ ?>

                            <div class="lp-item">

                                <div class="lp-thumb">
                                    <a href="product-details.php?id=<?= $product['id']; ?>">
                                        <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?= $product['image']; ?>"
                                            style="width:80px; height:80px; object-fit:cover;">
                                    </a>
                                </div>

                                <div class="lp-content">
                                    <h4><?= $product['name']; ?></h4>
                                    <span>₹<?= $product['price']; ?></span>
                                </div>

                            </div>

                            <?php } ?>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>

</main>

<?php include("common/footer.php"); ?>

</body>
</html>