<?php
include("../config/config.php");
if(!isset($_SESSION['user_id'])){

    $_SESSION['error'] = "Please login first!";
    
    header("Location: auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = $conn->prepare("SELECT * FROM blogs WHERE id = ?");
    $query->execute([$id]);     
    $blogs = $query->fetch(PDO::FETCH_ASSOC);

    
}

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
            <div class="app-content-header">
                <!--begin::Container-->
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Edit Blog</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Blogs</a></li>
                            </ol>
                        </div>
                    </div>

                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>

            <!-- Header -->
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row mb-3">


                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="card ">

                                <div class="card-header">
                                    <h3 class="card-title"> Blogs</h3>

                                    <div class="col-sm-6 float-end text-end">
                                        <a href="http://localhost/e_commerce_site/backend/blog/index.php"
                                            class="btn btn-primary">
                                            Back
                                        </a>
                                    </div>
                                </div>
                                <!-- col-sm-6 text-end -->

                                <form method="POST" action="blog-action.php" enctype="multipart/form-data">
                                    <div class="card-body">

                                        <div class="row">




                                            <!-- Product Name -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="hidden" class="form-control" name="id"
                                                        value="<?= $category['id']; ?>" required>

                                                    <label class="form-label">Title</label>
                                                    <input type="text" name="title" class="form-control"
                                                        value="<?= $blogs['title']; ?>" required>
                                                </div>

                                            </div>
                                        </div>

                                        <!-- Image -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Image</label>
                                               
                                                    <input type="file" name="image" class="form-control" required>

                                                    <input type="hidden" name="old_image"
                                                        value="<?= $blogs['image']; ?>" >

                                                    <?php if(!empty($blogs['image'])){ ?>
                                                    <div style="margin-top:10px;">
                                                        <img src="../assets/images/<?php echo $blogs['image']; ?>"
                                                            width="100">
                                                        <p><?php echo $blogs['image']; ?></p>
                                                    </div>
                                                    <?php } ?>
                                                   </div>
                                        </div>
                                        <!-- price -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Short Description</label>
                                             
                                                <textarea name="short_description" class="form-control"
                                                    rows="3" required><?php echo $blogs['short_description']; ?></textarea>
                                           
                                                  </div>
                                        </div>
                                        <!-- mrp -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="content" class="form-control"
                                                    rows="3" required><?php echo $blogs['content']; ?></textarea>
                                            
                                            </div>
                                        </div>

                                    </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" name="blog-submit" class="btn btn-primary">Submit</button>
                            </div>

                            </form>
                        </div>

                    </div>
                </div>
            </div>
    </div>

    </main>

    <!--begin::App Main-->
    <!--begin::Footer-->
    <?php include("../common/footer.php"); ?>
    <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous">
    </script>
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
        if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !==
            'undefined') {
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
</body>
<!--end::Body-->

</html>