<?php

include("config/config.php");

$query = $conn->query("
    SELECT * FROM contact_messages
    ORDER BY id DESC
");
$query = $conn->query("SELECT * FROM products");
$messages = $query->fetchAll(PDO::FETCH_ASSOC);





if(isset($_GET['products-delete-id'])){
    $id = $_GET['products-delete-id'];
    $query = $conn->prepare("DELETE FROM contact_messages WHERE id  = ?");
    $result = $query->execute([$id]); 
    if($result){
        header('Location: contact_messages.php');
    }else{
        header('Location: contact_messages.php');
    }
} 


?>
<?php


$limit = 10;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$start = ($page - 1) * $limit;


// FETCH DATA
$query = $conn->prepare("
    SELECT * FROM contact_messages
    ORDER BY id DESC
    LIMIT :start, :limit
");

$query->bindValue(':start', $start, PDO::PARAM_INT);
$query->bindValue(':limit', $limit, PDO::PARAM_INT);

$query->execute();

$contact_messages = $query->fetchAll(PDO::FETCH_ASSOC);


// TOTAL RECORDS
$totalQuery = $conn->query("
    SELECT COUNT(*) as total 
    FROM contact_messages
");

$totalRow = $totalQuery->fetch(PDO::FETCH_ASSOC);

$totalRecords = $totalRow['total'];

$totalPages = ceil($totalRecords / $limit);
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

    <!-- App Content Header -->
    <div class="app-content-header">

        <div class="container-fluid">

            <div class="row align-items-center">

                <div class="col-12 col-md-6 mb-2 mb-md-0">

                    <h3 class="mb-0">
                        Contact Messages
                    </h3>

                </div>

                <div class="col-12 col-md-6">

                    <ol class="breadcrumb float-md-end mb-0">

                        <li class="breadcrumb-item">
                            <a href="#">Home</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="#">Messages</a>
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
                    <div class="card w-100">

                        <!-- Card Header -->
                        <div class="card-header">

                            <div class="d-flex justify-content-between align-items-center">

                                <h3 class="card-title mb-0">
                                    Contact Messages
                                </h3>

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

                                        <th>Email</th>

                                        <th>Subject</th>

                                        <th>Message</th>

                                        <th>Date</th>

                                        <th style="width: 80px">Action</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php foreach($contact_messages as $row){ ?>

                                    <tr>

                                        <td>
                                            <?php echo $row['id']; ?>
                                        </td>

                                        <td>
                                            <?php echo $row['name']; ?>
                                        </td>

                                        <td>
                                            <?php echo $row['email']; ?>
                                        </td>

                                        <td>
                                            <?php echo $row['subject']; ?>
                                        </td>

                                        <td class="text-wrap" style="min-width:250px;">

                                            <?php echo $row['message']; ?>

                                        </td>

                                        <td>
                                            <?= date("d M Y h:i A", strtotime($row['created_at'])); ?>
                                        </td>

                                        <td>

                                            <a href="contact_messages.php?products-delete-id=<?= $row['id']; ?>"
                                                onclick="return checkDelete()"
                                                class="btn btn-danger btn-sm">

                                                <i class="bi bi-trash"></i>

                                            </a>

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
                                    href="contact_messages.php?page=<?= $page - 1 ?>">

                                    Previous

                                </a>

                            </li>

                            <!-- Page Numbers -->
                            <?php for($i = 1; $i <= $totalPages; $i++){ ?>

                            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">

                                <a class="page-link"
                                    href="contact_messages.php?page=<?= $i ?>">

                                    <?= $i ?>

                                </a>

                            </li>

                            <?php } ?>

                            <!-- Next -->
                            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">

                                <a class="page-link"
                                    href="contact_messages.php?page=<?= $page + 1 ?>">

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


</body>
<!--end::Body-->

</html>