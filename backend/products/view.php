<?php
include("../config/config.php");
if(!isset($_SESSION['user_id'])){

    $_SESSION['error'] = "Please login first!";
    
    header("Location: auth/login.php");
    exit;
}

if(isset($_GET['id'])){

    $id = $_GET['id'];



    
$stmt = $conn->prepare("
    
    SELECT 
        products.*,
        category.name AS category_name,
        brand.name AS brand_name

    FROM products

    LEFT JOIN category 
    ON products.category_id = category.id

    LEFT JOIN brand
    ON products.brand_id = brand.id

    WHERE products.id = :id
");
$stmt->bindParam(':id', $id);

    $stmt->execute();

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$product){
        echo "Product not found";
        exit;
    }
}
?>

<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

      
        <!--begin::App Main-->
<main class="app-main">

    <!-- App Content Header -->
    <div class="app-content-header">

        <div class="container-fluid">

            <div class="row align-items-center">

                <div class="col-12 col-md-6 mb-2 mb-md-0">

                    <h3 class="mb-0">
                        Products
                    </h3>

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
                                    Product Details
                                </h3>

                                <a href="http://localhost/e_commerce_site/backend/products/index.php"
                                    class="btn btn-primary btn-sm">

                                    Back

                                </a>

                            </div>

                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-0 table-responsive">

                            <table id="myTable"
                                class="table table-bordered table-hover align-middle mb-0">

                                <tbody>

                                    <tr>

                                        <th style="width: 200px;">
                                            Name
                                        </th>

                                        <td>
                                            <?php echo $product['name']; ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Image
                                        </th>

                                        <td>

                                            <img src="../assets/images/<?php echo $product['image']; ?>"
                                                class="img-fluid rounded border"
                                                style="max-height:150px; width:auto; object-fit:cover;">

                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Category
                                        </th>

                                        <td>
                                            <?php echo $product['category_name']; ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Brand
                                        </th>

                                        <td>
                                            <?php echo $product['brand_name']; ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Price
                                        </th>

                                        <td>
                                            ₹<?php echo $product['price']; ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            MRP
                                        </th>

                                        <td class="text-danger text-decoration-line-through fs-6 fs-md-5">

                                            ₹<?php echo $product['mrp']; ?>

                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Status
                                        </th>

                                        <td>
                                            <?php echo $product['status']; ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Created
                                        </th>

                                        <td>
                                            <?php echo $product['created']; ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Short Description
                                        </th>

                                        <td class="text-wrap">
                                            <?php echo $product['short_description']; ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Long Description
                                        </th>

                                        <td class="text-wrap">
                                            <?php echo $product['long_description']; ?>
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>
<!--end::App Main-->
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