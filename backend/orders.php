<?php
include("config/config.php");
if(!isset($_SESSION['user_id'])){

    $_SESSION['error'] = "Please login first!";
    
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];




$query = $conn->prepare("
    SELECT * 
    FROM orders
    ORDER BY id DESC
");

$query->execute();

$orders = $query->fetchAll(PDO::FETCH_ASSOC);

//pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;



//FETCH ONLY 10 RECORDS
// $query = $conn->prepare("SELECT * FROM orders LIMIT :start, :limit");
$query = $conn->prepare("
    SELECT * 
    FROM orders
    ORDER BY id DESC
    LIMIT :start, :limit
");
$query->bindValue(':start', $start, PDO::PARAM_INT);
$query->bindValue(':limit', $limit, PDO::PARAM_INT);
$query->execute();
$orders = $query->fetchAll();

// TOTAL RECORDS
$totalQuery = $conn->query("SELECT COUNT(*) as total FROM orders");
$totalRow = $totalQuery->fetch();

$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

// ORDER STATUS UPDATE
if (isset($_POST['order_id']) && isset($_POST['order_status'])) {

    $order_id = $_POST['order_id'];
    $status = $_POST['order_status'];

    // default update
    $sql = "UPDATE orders SET order_status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$status, $order_id]);

    // time update logic
    if ($status == "Processing") {

        $stmt = $conn->prepare("
            UPDATE orders 
            SET processing_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$order_id]);

    } elseif ($status == "Shipped") {

        $stmt = $conn->prepare("
            UPDATE orders 
            SET shipping_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$order_id]);

    } elseif ($status == "Delivered") {

        $stmt = $conn->prepare("
            UPDATE orders 
            SET delivered_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$order_id]);
    }

    $_SESSION['success'] = "Order status updated successfully";

    header("Location: orders.php");
    exit;
}
?>


<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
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
        <main class="app-main">
            <!--begin::App Content Header-->
            <div class="app-content-header">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!-- begin::Row -->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Orders</h3>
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

                    <!-- Card Body -->
                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table id="myTable" class="table table-hover table-striped mb-0 align-middle">

                                <thead class="table-dark">
                                    <tr>
                                        <th>Order Id</th>
                                        <th>Costomer</th>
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

$status = $order['order_status'];

$statusClass = '';

if($status == 'Pending'){
    $statusClass = 'bg-warning text-dark';
}
elseif($status == 'Processing'){
    $statusClass = 'bg-primary text-white';
}
elseif($status == 'Shipped'){
    $statusClass = 'bg-info text-dark';
}
elseif($status == 'Delivered'){
    $statusClass = 'bg-success text-white';
}
elseif($status == 'Cancelled'){
    $statusClass = 'bg-danger text-white';
}

?>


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

                                            <form action="" method="POST">

                                                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">


                                                <select name="order_status"
                                                    class="form-select form-select-sm border-0 <?= $statusClass; ?>"
                                                    onchange="this.form.submit()">

                                                    <option value="Pending"
                                                        <?= ($order['order_status'] == 'Pending') ? 'selected' : ''; ?>>
                                                        ⏳ Pending
                                                    </option>

                                                    <option value="Processing"
                                                        <?= ($order['order_status'] == 'Processing') ? 'selected' : ''; ?>>
                                                        ⚙️ Processing
                                                    </option>

                                                    <option value="Shipped"
                                                        <?= ($order['order_status'] == 'Shipped') ? 'selected' : ''; ?>>
                                                        🚚 Shipped
                                                    </option>

                                                    <option value="Delivered"
                                                        <?= ($order['order_status'] == 'Delivered') ? 'selected' : ''; ?>>
                                                        ✅ Delivered
                                                    </option>
                                                    <!-- <option value="delivered"
                                                        <?= $order['order_status'] == 'delivered' ? 'selected' : ''; ?>
                                                        <?= $order['order_status'] == 'cancelled' ? 'disabled' : ''; ?>>
                                                        ✅ Delivered
                                                    </option> -->

                                                    <option value="Cancelled"
                                                        <?= ($order['order_status'] == 'Cancelled') ? 'selected' : ''; ?>>
                                                      ❌ Cancelled
                                                    </option>
                                                    <!-- <option value="cancelled"
                                                        <?= ($order['order_status'] == 'cancelled') ? 'selected' : ''; ?>
                                                        <?= ($order['order_status'] == 'delivered') ? 'disabled' : ''; ?>>

                                                        ❌ Cancelled

                                                    </option> -->

                                                </select>

                                            </form>

                                        </td>

                                        <td>
                                            <?= date("d M Y", strtotime($order['created_at'])); ?>
                                        </td>

                                        <!-- ACTION -->
                                        <td class="text-center">

                                            <a href="order_details.php?id=<?= $order['id']; ?>"
                                                class="btn btn-sm btn-info">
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

            </div>
            <ul class="pagination mt-3 justify-content-center">
                <!-- Previous -->
                <li class="page-item  <?= ($page <= 1)? 'disabled' : '' ?>">
                    <a class="page-link" href="orders.php?page=<?= $page - 1 ?>">Previous</a>
                </li>

                <!-- Page Numbers -->
                <?php for($i = 1; $i <= $totalPages; $i++){ ?>
                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                    <a class="page-link" href="orders.php?page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php } ?>

                <!-- Next -->
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?> ">
                    <a class="page-link" href="orders.php?page=<?= $page+1 ?>">Next</a>
                </li>
            </ul>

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