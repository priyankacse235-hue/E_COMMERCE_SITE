<?php
include("../config/config.php");
if(!isset($_SESSION['user_id'])){

    $_SESSION['error'] = "Please login first!";
    
    header("Location: auth/login.php");
    exit;
}
$query = $conn->query("SELECT * FROM products");
$products = $query->fetchAll(PDO::FETCH_ASSOC);



if(isset($_GET['products-delete-id'])){
    $id = $_GET['products-delete-id'];
    $query = $conn->prepare("DELETE FROM products WHERE id  = ?");
    $result = $query->execute([$id]); 
    if($result){
        header('Location: index.php');
    }else{
        header('Location: index.php');
    }
} 

//pagination
$limit = 10;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

/* ================= FETCH PRODUCTS ================= */
$query = $conn->prepare("
    SELECT * 
    FROM products
      ORDER BY name ASC
    LIMIT :start, :limit
");

$query->bindValue(':start', $start, PDO::PARAM_INT);
$query->bindValue(':limit', $limit, PDO::PARAM_INT);
$query->execute();

$products = $query->fetchAll(PDO::FETCH_ASSOC);

/* ================= TOTAL RECORDS ================= */
$totalQuery = $conn->query("SELECT COUNT(*) as total FROM products");
$totalRow = $totalQuery->fetch(PDO::FETCH_ASSOC);

$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

?>


<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <?php include("../common/library.php"); ?>
</head>
<!--end::Head-->
<!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
        <!--begin::Header-->
        <?php include("../common/header.php"); ?>
        <!--end::Header-->

        <!--begin::Sidebar-->
        <?php include("../common/sidebar.php"); ?>
        <!--end::Sidebar-->

      
<main class="app-main">

    <!-- App Content Header -->
    <div class="app-content-header">

        <div class="container-fluid">

            <div class="row align-items-center">

                <div class="col-12 col-md-6 mb-2 mb-md-0">
                    <h3 class="mb-0">Products</h3>
                </div>

                <div class="col-12 col-md-6">

                    <ol class="breadcrumb float-md-end mb-0">

                        <li class="breadcrumb-item">
                            <a href="#">Home</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="#">Product</a>
                        </li>

                    </ol>

                </div>

            </div>

        </div>

    </div>

    <!-- App Content -->
    <div class="app-content">

        <div class="container-fluid">

            <div class="row">

                <div class="col-12">

                    <!-- Card -->
                    <div class="card">

                        <!-- Card Header -->
                        <div class="card-header">

                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">

                                <h3 class="card-title mb-0">
                                    Products
                                </h3>

                                <a href="create.php" class="btn btn-primary btn-sm">
                                    Add New Product
                                </a>

                            </div>

                        </div>

                        <!-- Search -->
                        <div class="px-3 pt-3">

                            <div class="input-group w-100">

                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>

                                <input type="text"
                                    id="searchInput"
                                    class="form-control"
                                    placeholder="Search product">

                            </div>

                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-0 table-responsive">

                            <table id="myTable"
                                class="table table-bordered table-hover text-nowrap mb-0">

                                <thead>

                                    <tr>

                                        <th style="width: 10px">#</th>
                                        <th>Name</th>
                                        <th>Image</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Price</th>
                                        <th>MRP</th>
                                        <th>Created-at</th>
                                        <th style="width: 150px">Action</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php foreach($products as $row){ ?>

                                    <tr>

                                        <td>
                                            <?php echo $row['id']; ?>
                                        </td>

                                        <td>
                                            <?php echo $row['name']; ?>
                                        </td>

                                        <td>

                                            <?php if (!empty($row['image'])) { ?>

                                            <img src="../assets/images/<?php echo $row['image']; ?>"
                                                class="img-fluid rounded"
                                                style="height:50px; width:50px; object-fit:cover;">

                                            <?php } ?>

                                        </td>

                                        <td>
                                            <?php echo $row['stock']; ?>
                                        </td>

                                        <td>
                                            <?php echo $row['status']; ?>
                                        </td>

                                        <td>
                                            ₹<?php echo $row['price']; ?>
                                        </td>

                                        <td>
                                            ₹<?php echo $row['mrp']; ?>
                                        </td>

                                        <td>
                                            <?php echo $row['created']; ?>
                                        </td>

                                        <td>

                                            <div class="d-flex gap-2 flex-wrap">

                                                <a href="view.php?id=<?= $row['id']; ?>"
                                                    class="btn btn-success btn-sm text-dark">

                                                    <i class="bi bi-eye"></i>

                                                </a>

                                                <a href="edit.php?id=<?= $row['id']; ?>"
                                                    class="btn btn-warning btn-sm text-dark">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <a href="index.php?products-delete-id=<?= $row['id']; ?>"
                                                    onclick="return checkDelete()"
                                                    class="btn btn-danger btn-sm">

                                                    <i class="bi bi-trash"></i>

                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-3">

                        <ul class="pagination flex-wrap">

                            <!-- Previous -->
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">

                                <a class="page-link"
                                    href="index.php?page=<?= $page - 1 ?>">

                                    Previous

                                </a>

                            </li>

                            <!-- Page Numbers -->
                            <?php for($i = 1; $i <= $totalPages; $i++){ ?>

                            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">

                                <a class="page-link"
                                    href="index.php?page=<?= $i ?>">

                                    <?= $i ?>

                                </a>

                            </li>

                            <?php } ?>

                            <!-- Next -->
                            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">

                                <a class="page-link"
                                    href="index.php?page=<?= $page + 1 ?>">

                                    Next

                                </a>

                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>
        <!--begin::Footer-->
        <?php include("../common/footer.php"); ?>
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

    <script>
    function checkDelete() {
        let user = confirm("Are you sure you want to delete");
        if (user) {
            return true;

        } else {
            return false;
        }
    }
    </script>
    <script>
    document.getElementById("searchInput").addEventListener("keyup", function() {

        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll("#myTable tbody tr");

        rows.forEach(function(row) {
            let text = row.innerText.toLowerCase();

            if (text.includes(value)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });

    });
    </script>
</body>
<!--end::Body-->

</html>