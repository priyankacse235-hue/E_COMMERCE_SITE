<?php include("../backend/config/config.php"); 


$query = $conn->prepare("
    SELECT * FROM blogs
    ORDER BY id DESC
    LIMIT 3
");

$query->execute();

$blogs = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="en">
<!--begin::Head-->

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

        <!-- area-bg -->
        <div class="area-bg" data-background="assets/img/bg/area_bg.jpg">

            <!-- banner-area -->
            <section class="banner-area banner-bg tg-motion-effects" data-background="assets/img/new3.png">
              <section class="banner-area banner-bg tg-motion-effects" 
    data-background="assets/img/new2.jpeg"
    style="
        background-image:url('assets/img/new2.jpeg');
         
         background-size: cover;
    background-position: center;
    overflow: hidden;
    border-bottom-left-radius: 50% 180px;
    border-bottom-right-radius: 50% 180px;

    ">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="banner-content">
                                <h1 class="title wow fadeInUp" data-wow-delay=".2s">Health Care+</h1>
                                <span class="sub-title wow fadeInUp" data-wow-delay=".4s">Pharmacy & Medical shop</span>
                                <a href="shop.php" class="btn wow fadeInUp" data-wow-delay=".6s">order now</a>
                            </div>
                            <!-- <div class="banner-img text-center wow fadeInUp" data-wow-delay=".8s">
                                <img src="assets/img/banner/banner_img.png" alt="">
                            </div> -->
                            <div class="banner-img text-center wow fadeInUp" data-wow-delay=".8s">
                                <img src="assets/img/banner/shape3.png" alt=""
                                    style="width:430px; max-width:100%; height:auto;" class="banner-responsive-img">
                            </div>

                            <style>
                            @media (max-width:768px) {
                                .banner-responsive-img {
                                    width: 300px !important;
                                }
                            }
                            </style>
                        </div>
                    </div>
                </div>
                <div class="banner-shape-wrap">

                    <!-- <img src="assets/img/banner/banner_shapen.png" alt=""
                        style="height:470px; width:455px;  margin-left:-140px; margin-top:-100px;"
                        class="tg-motion-effects5"> -->

                    <!-- <img src="assets/img/banner/banner_shape11.png" style="height:476px; width:463px;  margin-top:40px;;" alt=""
                        class="tg-motion-effects4"> -->


                    <!-- <div class="banner-img text-center wow fadeInUp" data-wow-delay=".8s">
                                    <img src="assets/img/banner/banner_shapen.png" alt=""> 
                                </div>-->
                    <!-- <img src="assets/img/banner/banner_shape3.png" style="height:376px; width:363px;" alt=""
                        class="tg-motion-effects3">
                    <img src="assets/img/banner/faq_img11.png" style="height:170px; width:155px;" alt=""
                        class="tg-motion-effects5"> -->


 <img src="assets/img/banner/shape0.png" style="height:376px; width:363px;" alt=""
                        class="tg-motion-effects3">
                     <img src="assets/img/banner/faq_img11.png" style="height:170px; width:155px;" alt=""
                        class="tg-motion-effects5">
                      <img src="assets/img/banner/banner_shape3.png" style="height:376px; width:363px;" alt=""
                        class="tg-motion-effects3">
                </div>

                
        </div>



        </section>
        <!-- banner-area-end -->


        </div>
        <!-- area-bg-end -->


        <section class="product-area-two product-bg-two" data-background="assets/img/bg/product_bg02.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-70">
                            <span class="sub-title">Balaji Medical Shop</span>
                            <h2 class="title">Trusted Healthcare Solutions</h2>
                            <div class="title-shape" data-background="assets/img/images/title_shape.png"></div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <?php 
                        $query = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 6");
                        $query->execute();
                        $products = $query->fetchAll();                     
                        foreach($products as $product){ 
                    ?>

                    <div class="col-lg-6 col-md-10">
                        <div class="product-item-two">
                            <div class="product-img-two">
                                <a href="product-details.php?id=<?php echo $product['id']; ?>">
                                    <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?php echo $product['image']; ?>"
                                        style="width:135px; height:154px; object-fit:cover;" alt="">
                                </a>
                            </div>
                            <div class="product-content-two">
                                <div class="product-info">
                                    <h4 class="title">
                                        <a href="product-details.php?id=<?php echo $product['id']; ?>">
                                            <?php echo $product['name']; ?>
                                        </a>
                                    </h4>
                                    <p><?php echo $product['short_description']; ?></p>
                                </div>
                                <div class="product-price">
                                    <h5 class="price">
                                        ₹ <?php echo $product['price']; ?>
                                    </h5>
                                    <a href="#" class="tag">Garden</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                </div>

            </div>
            </div>
            <div class="shop-now-btn text-center mt-40">
                <a href="shop.php" class="btn">Shop Now</a>
            </div>

            </div>
        </section>


        <!-- faq-area -->

        <section class="faq-area tg-motion-effects faq-bg" data-background="assets/img/bg/faq_bg.jpg">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-6 col-md-10">

                        <div>

                            <img src="assets/img/images/faq00.png" style="width:100%; height:100%; object-fit:contain;"
                                alt="">


                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="faq-content">
                            <div class="section-title mb-60">
                                <span class="sub-title">Customer Quotes</span>
                                <h2 class="title">Frequently <span>Asked</span> Questions.</h2>
                            </div>
                            <div class="faq-wrap">
                                <div class="accordion" id="accordionExample">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne" aria-expanded="true"
                                                aria-controls="collapseOne">
                                                Quality healthcare with expert doctors and best treatment.
                                            </button>
                                        </h2>
                                        <div id="collapseOne" class="accordion-collapse collapse show"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>We are dedicated to providing quality healthcare services with
                                                    experienced doctors and advanced medical facilities for better
                                                    patient care.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                                aria-expanded="false" aria-controls="collapseTwo">
                                                Modern healthcare ensures better diagnosis and treatment.
                                            </button>
                                        </h2>
                                        <div id="collapseTwo" class="accordion-collapse collapse"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Modern medical science has improved healthcare and treatment methods,
                                                    making life safer and healthier for everyone.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                                aria-expanded="false" aria-controls="collapseThree">
                                                Quality healthcare with advanced treatment and expert doctors.
                                            </button>
                                        </h2>
                                        <div id="collapseThree" class="accordion-collapse collapse"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>We are committed to providing safe, reliable and quality healthcare
                                                    services for better patient care and recovery.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="faq-shape-wrap">
                <img src="assets/img/images/faq_img4.png" style="opacity:0.4; width:283px; height:188px;" alt="">

                <!-- <img src="assets/img/images/faq_shape01.png" alt="" class="tg-motion-effects3">
                <img src="assets/img/images/faq_shape02.png" alt="" class="tg-motion-effects2">-->
            </div>
        </section>
        <!-- faq-area-end -->

        <!-- cta-area -->
        <section class="cta-area position-relative">
            <div class="cta-bg" data-background="assets/img/bg/cta_bg.jpeg"></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="cta-content">
                            <img src="assets/img/icons/cta_icon.png" alt="">
                            <h2 class="title">Get a Free Quote</h2>
                            <div class="cta-bottom">
                                <a href="shop.php" class="btn">buy now</a>
                                <a href="tel:+917898089538" class="btn call-btn"><i
                                        class="fas fa-headphones-alt"></i>make
                                    a call</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- cta-area-end -->

        <!-- blog-post-area -->



        <section class="blog-post-area ">
            <div class="container">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-70">
                            <span class="sub-title">Latest News</span>
                            <h2 class="title">Latest News Update</h2>
                            <div class="title-shape" data-background="assets/img/images/title_shape.png"></div>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center">

                    <?php foreach($blogs as $blog){ ?>

                    <div class="col-lg-4 col-md-6">

                        <div class="blog-post-item h-100 d-flex flex-column">

                            <div class="blog-post-thumb">
                                <a href="blog_details.php?id=<?= $blog['id']; ?>">

                                    <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?php echo $blog['image']; ?>"
                                        style="width:100%; height:230px; object-fit:cover;" alt="">



                                </a>
                            </div>

                            <div class="blog-post-content">

                                <div class="blog-meta">
                                    <ul class="list-wrap">
                                        <li>
                                            <a href="blog_details.php">
                                                <i class="fas fa-user"></i>Drx Shubham
                                            </a>
                                        </li>

                                        <li>
                                            <i class="fas fa-calendar-alt"></i>

                                            <?= date('d M Y', strtotime($blog['created_at'])); ?>
                                        </li>
                                    </ul>
                                </div>

                                <h4 class="title" style="min-height:55px; margin-bottom:8px;">
                                    <a href="blog-details.php?id=<?= $blog['id']; ?>">
                                        <?= $blog['title']; ?>
                                    </a>
                                </h4>

                                <p style="min-height:55px; margin-bottom:15px;">
                                    <?= substr($blog['short_description'],0,80); ?>...
                                </p>

                                <div class="blog-post-bottom">

                                    <a href="blog_details.php?id=<?= $blog['id']; ?>" class="link-btn">
                                        Read More
                                    </a>

                                    <a href="blog_details.php?id=<?= $blog['id']; ?>" class="link-arrow">
                                        <i class="fas fa-angle-right"></i>
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                    <?php } ?>

                </div>

            </div>
        </section>
        <!-- blog-post-area-end -->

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

</html>