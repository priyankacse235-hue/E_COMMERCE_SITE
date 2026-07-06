<?php include("../backend/config/config.php");



$query = $conn->prepare("
    SELECT * FROM blogs
    ORDER BY id DESC
    
");

$query->execute();

$blogs = $query->fetchAll(PDO::FETCH_ASSOC);

//pagination
$limit = 9;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

/* ================= FETCH PRODUCTS ================= */
$query = $conn->prepare("
    SELECT * 
    FROM blogs
      ORDER BY title ASC
    LIMIT :start, :limit
");

$query->bindValue(':start', $start, PDO::PARAM_INT);
$query->bindValue(':limit', $limit, PDO::PARAM_INT);
$query->execute();

$blogs = $query->fetchAll(PDO::FETCH_ASSOC);

/* ================= TOTAL RECORDS ================= */
$totalQuery = $conn->query("SELECT COUNT(*) as total FROM blogs");
$totalRow = $totalQuery->fetch(PDO::FETCH_ASSOC);

$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

?>

<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <title> index page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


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
        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/blog.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">Blogs</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Latest Blogs</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
   
 <section class="blog-post-area ">
            <div class="container">

                <!-- <div class="row"> -->
                    <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-70">
                            <span class="sub-title">Latest News</span>
                            <h2 class="title">Latest News Update</h2>
                            <div class="title-shape" data-background="assets/img/images/title_shape.png"></div>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <?php foreach($blogs as $blog){ ?>

                    <div class="col-lg-4 col-md-6 mb-4">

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
                 <ul class="pagination mt-3 justify-content-center">
                                <!-- Previous -->
                                <li class="page-item  <?= ($page <= 1)? 'disabled' : '' ?>">
                                    <a class="page-link" href="blogs.php?page=<?= $page - 1 ?>">Previous</a>
                                </li>

                                <!-- Page Numbers -->
                                <?php for($i = 1; $i <= $totalPages; $i++){ ?>
                                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                                    <a class="page-link" href="blogs.php?page=<?= $i ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                                <?php } ?>

                                <!-- Next -->
                                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?> ">
                                    <a class="page-link" href="blogs.php?page=<?= $page+1 ?>">Next</a>
                                </li>
                            </ul>


            </div>
        </section>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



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
