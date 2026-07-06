<?php 

include("../backend/config/config.php");

/* SEARCH VALUE */
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

/* DEFAULT EMPTY ARRAY */
$products = [];

/* SEARCH QUERY */
if (!empty($search)) {

    $stmt = $conn->prepare("
        SELECT * 
        FROM products
        WHERE LOWER(name) LIKE LOWER(:search)
        ORDER BY id DESC
    ");

    $stmt->execute([
        ':search' => '%' . $search . '%'
    ]);

   
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search Products</title>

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

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/shope.png">

            <div class="container">
                <div class="row">
                    <div class="col-lg-12">

                        <div class="breadcrumb-content">

                            <h2 class="title">Search Products</h2>

                            <nav>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="index.php">Home</a>
                                    </li>

                                    <li class="breadcrumb-item active">
                                        Search
                                    </li>
                                </ol>
                            </nav>

                        </div>

                    </div>
                </div>
            </div>

        </section>
       

                <?php if (!empty($products)) { ?>

                    <?php foreach ($products as $row) { ?>

                     

                                        <?= htmlspecialchars($row['name']); ?>

                                   

                                        ₹<?= $row['price']; ?>

                                   
                              

                    <?php } ?>

                <?php } else { ?>

                    <div class="col-12">

                        <div class="alert alert-danger text-center">

                            <?php if (!empty($search)) { ?>

                                No Product Found for
                                "<strong><?= htmlspecialchars($search); ?></strong>"

                            <?php } else { ?>

                                Product Not Available

                            <?php } ?>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div> 
        <!-- SEARCH PRODUCTS SECTION -->
        <section class="shop-area shop-bg" data-background="assets/img/bg/shop_bg.jpg">

            <div class="container custom-container-five">

                <div class="shop-inner-wrap">

                    <div class="row">

                        <!-- PRODUCTS FULL WIDTH -->
                        <div class="col-12">

                            <!-- TOP -->
                            <div class="shop-top-wrap">

                                <div class="row align-items-center">

                                    <div class="col-md-6">

                                        <div class="shop-showing-result">

                                            <p>

                                                Showing <?= count($products); ?> results

                                                <?php if(!empty($search)){ ?>

                                                for
                                                "<strong><?= htmlspecialchars($search); ?></strong>"

                                                <?php } ?>

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- PRODUCTS GRID -->
                            <div class="shop-item-wrap">

                                <div class="row">

                                    <?php if(!empty($products)){ ?>

                                    <?php foreach ($products as $product) { 

                                $catQuery = $conn->prepare("SELECT name FROM category WHERE id = ?");
                                $catQuery->execute([$product['category_id']]);
                                $category = $catQuery->fetch();

                            ?>

                                   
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


                                         

                                            <!-- CONTENT -->
                                            <div class="product-content-three">

                                                <a href="#" class="tag">

                                                    <?= $category['name']; ?>

                                                </a>

                                                <h2 class="title">

                                                    <a href="product-details.php?id=<?php echo $product['id']; ?>">

                                                        <?= $product['name']; ?>

                                                    </a>

                                                </h2>

                                                <h2 class="price">

                                                    ₹ <?= $product['price']; ?>

                                                </h2>

                                                <div class="product-cart-wrap">

                                                    <form action="#">

                                                        <div class="cart-plus-minus">

                                                            <input type="text" value="1">

                                                        </div>

                                                    </form>

                                                </div>

                                            </div>

                                            <!-- SHAPE -->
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

                                    <?php } else { ?>

                                    <!-- NO PRODUCT -->
                                    <div class="col-12">

                                        <div class="alert alert-danger text-center">

                                            No Product Found for

                                            "<strong><?= htmlspecialchars($search); ?></strong>"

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

    <!-- JS -->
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