<?php
include("config/config.php");
if(!isset($_SESSION['user_id'])){

    $_SESSION['error'] = "Please login first!";
    
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ORDER ID */
$order_id = $_GET['id'];

/* SINGLE ORDER FETCH */
$query = $conn->prepare("
    SELECT * 
    FROM orders 
    WHERE id = ? AND user_id = ?
");

$query->execute([$order_id, $user_id]);

$order = $query->fetch(PDO::FETCH_ASSOC);

?>
<?php

$item_query = $conn->prepare("
    SELECT * 
    FROM order_items 
    WHERE order_id = ?
");

$item_query->execute([$order_id]);

$items = $item_query->fetchAll(PDO::FETCH_ASSOC);


?>


<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    <?php include("common/library.php"); ?>
</head>
<!--end::Head-->
<!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
        <!--begin::Header-->
        <?php include("common/header.php"); ?>
        <!--end::Header-->

        <!--begin::Sidebar-->
        <?php include("common/sidebar.php"); ?>
        <!--end::Sidebar-->

        <!--begin::App Main-->
        <?php
// ORDER FETCH (ASSUMING ID COMES FROM URL)
$order_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

// SAFE CHECK (VERY IMPORTANT)
if(!$order){
    echo "<h3 style='color:red; text-align:center;'>Order not found</h3>";
    exit;
}

// ORDER ITEMS
$itemStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemStmt->execute([$order_id]);
$items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

?>
        <?php

$status = $order['order_status'];

$badgeClass = '';

if($status == 'Pending'){
    $badgeClass = 'bg-warning text-dark';
}
elseif($status == 'Processing'){
    $badgeClass = 'bg-primary text-white';
}
elseif($status == 'Shipped'){
    $badgeClass = 'bg-info text-dark';
}
elseif($status == 'Delivered'){
    $badgeClass = 'bg-success text-white';
}
elseif($status == 'Cancelled'){
    $badgeClass = 'bg-danger text-white';
}

?>

        <main class="app-main">
            <!--begin::App Content Header-->
            <div class="app-content-header">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!-- begin::Row -->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Order Details</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Orders</a></li>
                            </ol>
                        </div>
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>
            <div class="container-fluid py-4">

                <div class="card shadow border-0 rounded-4">

                    <!-- Card Header -->
                    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">

                        <h5 class="mb-0 fw-bold">Costomer Orders</h5>

                    </div>

                    <div class="container-fluid py-4">

                        <div class="row g-4">

                            <!-- LEFT SIDE -->
                            <div class="col-lg-4">

                                <div class="card border-0 shadow-sm rounded-4">

                                    <div class="card-body">
                                        <a href="orders.php" class="btn btn-dark rounded-pill px-4">
                                            <i class="fa fa-arrow-left me-2"></i> Back
                                        </a>

                                        <!-- TOP -->
                                        <div class="d-flex justify-content-between align-items-center mb-4">

                                            <div>
                                                <p class="text-secondary mb-1">Orders</p>

                                                <h2 class="fw-bold mb-0">
                                                    #<?= $order['id']; ?>
                                                </h2>
                                            </div>

                                            <!-- <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill">
                                                Shipping
                                            </span> -->
                                            <span class="badge <?= $badgeClass; ?> px-3 py-2 rounded-pill">
                                                <?= $status; ?>
                                            </span>

                                        </div>

                                        <!-- CUSTOMER -->
                                        <div class="border rounded-4 p-3 mb-4">

                                            <div class="d-flex align-items-center">

                                                <div class="bg-danger text-white rounded-3 d-flex align-items-center justify-content-center fw-bold me-3"
                                                    style="width:65px; height:65px;">
                                                    <i class="fa fa-user"></i>
                                                </div>

                                                <div>

                                                    <h5 class="fw-bold mb-1">
                                                        <?= $order['full_name']; ?>
                                                    </h5>

                                                    <p class="text-secondary mb-0">
                                                        <?= $order['address']; ?>
                                                    </p>

                                                </div>

                                            </div>

                                            <hr>

                                            <div class="mb-3">

                                                <small class="text-secondary">
                                                    Primary Contact
                                                </small>

                                                <h6 class="mb-0 fw-semibold">
                                                    <?= $order['full_name']; ?>
                                                </h6>

                                            </div>

                                            <div>

                                                <small class="text-secondary">
                                                    Email
                                                </small>

                                                <h6 class="mb-0 fw-semibold">
                                                    <?= $order['email']; ?>
                                                </h6>

                                            </div>

                                        </div>




                                        <!-- ACTIVITY -->
                                        <div>

                                            <div class="d-flex justify-content-between align-items-center mb-4">

                                                <h5 class="fw-bold mb-0">
                                                    Activity
                                                </h5>



                                            </div>

                                            <!-- ORDER CONFIRMED -->
                                            <div class="d-flex mb-4">

                                                <div class="me-3">

                                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width:40px; height:40px;">

                                                        <i class="fa fa-check"></i>

                                                    </div>

                                                </div>

                                                <div>

                                                    <h6 class="fw-bold mb-1">
                                                        Order Confirmed
                                                    </h6>

                                                    <p class="text-secondary mb-0">
                                                        <?= date("d M Y h:i A", strtotime($order['created_at'])); ?>
                                                    </p>

                                                </div>

                                            </div>

                                            <!-- ORDER PACKED -->
                                            <?php if(!empty($order['processing_at'])){ ?>

                                            <div class="d-flex mb-4">

                                                <div class="me-3">

                                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width:40px; height:40px;">

                                                        <i class="fa fa-box"></i>

                                                    </div>

                                                </div>

                                                <div>

                                                    <h6 class="fw-bold mb-1">
                                                        Order Packed
                                                    </h6>

                                                    <p class="text-secondary mb-0">
                                                        <?= date("d M Y h:i A", strtotime($order['processing_at'])); ?>
                                                    </p>

                                                </div>

                                            </div>

                                            <?php } ?>

                                            <!-- SHIPPED -->
                                            <?php if(!empty($order['shipping_at'])){ ?>

                                            <div class="d-flex mb-4">

                                                <div class="me-3">

                                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width:40px; height:40px;">

                                                        <i class="fa fa-truck"></i>

                                                    </div>

                                                </div>

                                                <div>

                                                    <h6 class="fw-bold mb-1">
                                                        Shipped
                                                    </h6>

                                                    <p class="text-secondary mb-0">
                                                        <?= date("d M Y h:i A", strtotime($order['shipping_at'])); ?>
                                                    </p>

                                                </div>

                                            </div>

                                            <?php } ?>

                                            <!-- DELIVERED -->
                                            <?php if(!empty($order['delivered_at'])){ ?>

                                            <div class="d-flex">

                                                <div class="me-3">

                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width:40px; height:40px;">

                                                        <i class="fa fa-home"></i>

                                                    </div>

                                                </div>

                                                <div>

                                                    <h6 class="fw-bold mb-1">
                                                        Delivered
                                                    </h6>

                                                    <p class="text-secondary mb-0">
                                                        <?= date("d M Y h:i A", strtotime($order['delivered_at'])); ?>
                                                    </p>

                                                </div>


                                            </div>

                                            <?php } ?>
                                            <!-- CANCELLED -->
                                            <?php if(!empty($order['canceled_at'])){ ?>

                                            <div class="d-flex mb-4">

                                                <div class="me-3">

                                                    <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width:40px; height:40px;">

                                                        <i class="fa fa-times"></i>

                                                    </div>

                                                </div>

                                                <div>

                                                    <h6 class="fw-bold mb-1">
                                                        Cancelled
                                                    </h6>

                                                    <p class="text-secondary mb-0">
                                                        <?= date("d M Y h:i A", strtotime($order['canceled_at'])); ?>
                                                    </p>

                                                </div>

                                            </div>

                                            <?php } ?>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- RIGHT SIDE -->
                            <div class="col-lg-8">

                                <div class="card border-0 shadow-sm rounded-4">

                                    <div class="card-body p-4">

                                        <!-- TOP -->
                                        <div class="d-flex justify-content-between flex-wrap mb-5">

                                            <!-- FROM -->
                                            <div>

                                                <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center fw-bold mb-3"
                                                    style="width:80px; height:80px;">
                                                    BMS
                                                </div>

                                                <small class="text-secondary">
                                                    FROM
                                                </small>

                                                <h4 class="fw-bold">


                                                    Balaji Medical Store
                                                </h4>

                                                <p class="text-secondary">
                                                    Nai Garhi, Akouri <br>
                                                    Madhya Pradesh - 486340 <br>
                                                    India
                                                </p>

                                            </div>

                                            <!-- TO -->
                                            <div class="text-end ">

                                                <h4 class="fw-bold">
                                                    <?= $order['full_name']; ?>
                                                </h4>

                                                <p class="mb-1">
                                                    Customer No:<?= $order['mobile']; ?>
                                                </p>

                                                <p class="mb-1">
                                                    Invoice No: #INV-<?= $order['id']; ?>
                                                </p>

                                                <p class="mb-4">
                                                    <?= date("d M Y", strtotime($order['created_at'])); ?>

                                                </p>

                                                <small class="text-secondary">
                                                    SHIP TO
                                                </small>

                                                <p class="mb-0">
                                                    <?= $order['city']; ?>
                                                    <?= $order['pincode']; ?>
                                                    <br>
                                                    <?= $order['address']; ?>

                                                </p>

                                            </div>

                                        </div>


                                        <!-- TABLE -->
                                        <div class="table-responsive mb-5">

                                            <table class="table table-bordered align-middle">

                                                <thead class="table-light">

                                                    <tr>
                                                        <th>Item</th>
                                                        <th>Description</th>
                                                        <th>Price</th>
                                                        <th>Qty</th>
                                                        <th>Total</th>
                                                    </tr>

                                                </thead>

                                                <tbody>


                                                    <?php foreach($items as $item){ ?> <tr>

                                                        <td>
                                                            <?= $item['product_id']; ?>
                                                        </td>

                                                        <td>
                                                            <?= $item['product_name']; ?>
                                                        </td>

                                                        <td>
                                                            ₹<?= $item['product_price']; ?>
                                                        </td>

                                                        <td>
                                                            <?= $item['quantity']; ?>
                                                        </td>

                                                        <td>
                                                            ₹<?= $item['product_price'] * $item['quantity']; ?>
                                                        </td>

                                                    </tr>

                                                    <?php } ?>

                                                </tbody>

                                            </table>

                                        </div>

                                        <!-- SUMMARY -->
                                        <div class="row justify-content-end">

                                            <div class="col-lg-5">

                                                <div class="border rounded-4 p-4 bg-light">

                                                    <div class="d-flex justify-content-between mb-3">
                                                        <span>Subtotal</span>
                                                        <strong>₹<?= $order['total_amount']; ?></strong>
                                                    </div>

                                                    <div class="d-flex justify-content-between mb-3">
                                                        <span>Shipping</span>
                                                        <strong> ₹00 </strong>
                                                    </div>



                                                    <hr>

                                                    <div class="d-flex justify-content-between">

                                                        <h5 class="fw-bold mb-0">
                                                            Total
                                                        </h5>

                                                        <h5 class="fw-bold mb-0">
                                                            ₹<?= $order['total_amount']; ?>
                                                        </h5>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <!-- NOTE -->
                                        <div class="mt-5">


                                            <h6 class="fw-bold">
                                                External Note
                                            </h6>

                                            <p class="text-secondary mb-0">
                                                Thank you for your order. We appreciate your trust in Balaji Medical
                                                Store.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </main>
        <!--end::App Main-->

        <!--begin::Footer-->
        <?php include("common/footer.php"); ?>
        <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->
    <!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
    <!--end::Required Plugin(Bootstrap 5)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <script src="<?= BACKEND_BASE_URL; ?>assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
    const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
    };
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: {
                    theme: Default.scrollbarTheme,
                    autoHide: Default.scrollbarAutoHide,
                    clickScroll: Default.scrollbarClickScroll,
                },
            });
        }
    });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>



</body>
<!--end::Body-->

</html>