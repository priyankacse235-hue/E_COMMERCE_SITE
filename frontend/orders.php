<?php include("../backend/config/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= PAGINATION ================= */
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

/* ================= FILTER ================= */
$from_date = $_GET['from_date'] ?? '';
$to_date   = $_GET['to_date'] ?? '';

/* ================= MAIN QUERY ================= */
$sql = "
    SELECT * 
    FROM orders 
    WHERE user_id = ?
";

$params = [$user_id];

/* DATE FILTER */
if(!empty($from_date) && !empty($to_date)){
    $sql .= " AND DATE(created_at) BETWEEN ? AND ? ";
    $params[] = $from_date;
    $params[] = $to_date;
}

$sql .= " ORDER BY id DESC LIMIT $start, $limit";

$query = $conn->prepare($sql);
$query->execute($params);
$orders = $query->fetchAll(PDO::FETCH_ASSOC);

/* ================= TOTAL RECORDS ================= */
$countSql = "
    SELECT COUNT(*) as total 
    FROM orders 
    WHERE user_id = ?
";

$countParams = [$user_id];

if(!empty($from_date) && !empty($to_date)){
    $countSql .= " AND DATE(created_at) BETWEEN ? AND ? ";
    $countParams[] = $from_date;
    $countParams[] = $to_date;
}

$countQuery = $conn->prepare($countSql);
$countQuery->execute($countParams);

$totalRecords = $countQuery->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalRecords / $limit);


?>
<!doctype html>
<html lang="en">
<!--begin::Head-->


<!-- CSS here -->

<head>
    <title> index page</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />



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

        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/order.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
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
        <div class="container-fluid py-4">

            <div class="card shadow border-0 rounded-4">

                <!-- Card Header -->
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">


                    <h5 class="mb-0 fw-bold">My Orders</h5>
                </div>



                <!-- Card Body -->
                <div class="card-body p-0">

                    <div class="table-responsive">


                        <form method="GET" class="row g-2 mb-3">

                            <div class="col-md-3">
                                <input type="date" name="from_date" class="form-control"
                                    value="<?= $_GET['from_date'] ?? '' ?>">
                            </div>

                            <div class="col-md-3">
                                <input type="date" name="to_date" class="form-control"
                                    value="<?= $_GET['to_date'] ?? '' ?>">
                            </div>

                            <div class="col-md-3">
                                <button class="btn btn-primary">Filter</button>
                                <a href="orders.php" class="btn btn-secondary">Reset</a>
                            </div>

                        </form>


                        <table id="myTable" class="table table-hover table-striped mb-0 align-middle">

                            <thead class="table-dark">
                                <tr>
                                    <th>Order Id</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>

                                    <th>Total Amount</th>
                                    <th>Payment Status</th>
                                    <th>Order Status</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>


                                <?php if(count($orders) > 0){ ?>

                                <?php foreach($orders as $order){ ?>

                                <?php
        
                                    /* PRODUCTS FETCH */
                                   $item_query = $conn->prepare("
                                   SELECT product_name, quantity 
                                 FROM order_items 
                                   WHERE order_id = ?
                                       ");

                                     $item_query->execute([$order['id']]);

                                         $items = $item_query->fetchAll(PDO::FETCH_ASSOC);

                                          ?>

                                <tr>

                                    <!-- ORDER ID -->
                                    <td>
                                        #<?= $order['id']; ?>
                                    </td>
                                    <td>
                                        <?= $order['full_name']; ?>
                                    </td>
                                    <td>
                                        <?= $order['email']; ?>
                                    </td>
                                    <td>
                                        <?= $order['mobile']; ?>
                                    </td>


                                    <td>
                                        ₹<?= $order['total_amount']; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">
                                            <?= $order['payment_status']; ?>
                                        </span>
                                    </td>
                                    <!-- <td>
                                        <span>
                                            <?= $order['order_status'];?>
                                        </span>

                                    </td> -->
                                    <td>

                                        <?php

$status = $order['order_status'];

$statusClass = '';
$statusIcon = '';

if($status == 'Pending'){
    $statusClass = 'bg-warning text-dark';
    $statusIcon = '⏳';
}
elseif($status == 'Processing'){
    $statusClass = 'bg-primary text-white';
    $statusIcon = '⚙️';
}
elseif($status == 'Shipped'){
    $statusClass = 'bg-info text-dark';
    $statusIcon = '🚚';
}
elseif($status == 'delivered'){
    $statusClass = 'bg-success text-white';
    $statusIcon = '✅';
}
elseif($status == 'cancelled'){
    $statusClass = 'bg-danger text-white';
    $statusIcon = '❌';
}

?>

                                        <span class="badge <?= $statusClass; ?> px-3 py-2">
                                            <?= $statusIcon . ' ' . $status; ?>
                                        </span>

                                    </td>

                                    <td>
                                        <?= date("d M Y", strtotime($order['created_at'])); ?>
                                    </td>

                                    <!-- ACTION -->
                                    <td class="text-center">

                                        <a href="order_details.php?id=<?= $order['id']; ?>" class="btn btn-sm btn-info">
                                            Details
                                        </a>

                                    </td>

                                </tr>

                                <?php } ?>

                                <?php } else { ?>

                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        No Orders Found
                                    </td>
                                </tr>

                                <?php } ?>

                            </tbody>



                        </table>

                    </div>

                </div>

            </div>
            <ul class="pagination mt-3 justify-content-center">
                <!-- Previous -->
                <li class="page-item  <?= ($page <= 1)? 'disabled' : '' ?>">
                    <a class="page-link"
                        href="orders.php?page=<?= $page - 1 ?>&from_date=<?= $from_date ?>&to_date=<?= $to_date ?>">Previous</a>
                </li>

                <!-- Page Numbers -->
                <?php for($i = 1; $i <= $totalPages; $i++){ ?>
                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                    <a class="page-link"
                        href="orders.php?page=<?= $i ?>&from_date=<?= $from_date ?>&to_date=<?= $to_date ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php } ?>

                <!-- Next -->
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?> ">
                    <a class="page-link"
                        href="orders.php?page=<?= $page+1 ?>&from_date=<?= $from_date ?>&to_date=<?= $to_date ?>">Next</a>
                </li>
            </ul>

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


<!-- Mirrored from themegenix.net/html/bemet/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 20 May 2025 13:17:26 GMT -->