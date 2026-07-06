<?php
include("config/config.php");

if(!isset($_SESSION['user_id'])){

    $_SESSION['error'] = "Please login first!";
    
    header("Location: auth/login.php");
    exit;
}

$id = $_SESSION['user_id'];


// GET USER DATA
$query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$query->execute([$id]);

$users = $query->fetch(PDO::FETCH_ASSOC);


// UPDATE PROFILE
if(isset($_POST['update'])){

    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $mobile = $_POST['mobile'];

    // OLD IMAGE
    $image_name = $users['profile_image'];

    // NEW IMAGE CHECK
    if(!empty($_FILES['profile_image']['name'])){

        $image = $_FILES['profile_image']['name'];
        $tmp_name = $_FILES['profile_image']['tmp_name'];

        $image_name = time() . '_' . $image;

        move_uploaded_file($tmp_name, "assets/images/" . $image_name);
    }

    $update_query = $conn->prepare("
        UPDATE users 
        SET 
            fullName = ?, 
            email = ?, 
            mobileNo = ?,
            profile_image = ?
        WHERE id = ?
    ");

    $update_query->execute([
        $name,
        $email,
        $mobile,
        $image_name,
        $id
    ]);
    
    $_SESSION['success'] = "Profile Updated Successfully";

    header("Location: admin-profile-update.php");
    exit;
}
?>
<?php

// CHANGE PASSWORD
if(isset($_POST['update_password'])){

    $user_id = $_SESSION['user_id'];

    $password         = $_POST['password'];
    $new_password     = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // GET USER
    $query = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $query->execute([$user_id]);

    $user = $query->fetch(PDO::FETCH_ASSOC);


    // CHECK CURRENT PASSWORD
    if(md5($password) == $user['password']){
        // CHECK CONFIRM PASSWORD
        if($new_password == $confirm_password){

            // HASH NEW PASSWORD
           $hashedPassword = md5($new_password);
            // UPDATE PASSWORD
            $update = $conn->prepare("
                UPDATE users 
                SET password = ? 
                WHERE id = ?
            ");

            $result = $update->execute([
                $hashedPassword,
                $user_id
            ]);

            if($result){

                $_SESSION['success'] = "Password Changed Successfully";

            }else{

                $_SESSION['error'] = "Something Went Wrong";
            }

        }else{

            $_SESSION['error'] = "New Password And Confirm Password Do Not Match";
        }

    }else{

        $_SESSION['error'] = "Current Password Is Incorrect";
    }

    header("Location:admin-profile-update.php");
    exit;
}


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
        <main class="app-main">
            <!--begin::App Content Header-->
            <div class="app-content-header">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!-- begin::Row -->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Update Your Profile</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Profile</a></li>
                                </ol>
                        </div>
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>

            <div class="row">

                <div class="account-wrapper d-flex justify-content-center py-5 col-md-6">

                    <div class="account-content w-100" style="max-width:600px;">

                        <div class="card shadow border-0 rounded-4">

                            <div class="card-body p-4">

                                <h3 class="mb-4 text-center">My Account</h3>

                                <form action="" method="POST" enctype="multipart/form-data">

                                    <!-- PROFILE IMAGE -->
                                    <div class="position-relative text-center mb-4"
                                        style="width:120px; height:120px; margin:auto;">

                                        <label for="profileInput"
                                            class="rounded-circle border border-primary d-flex align-items-center justify-content-center w-100 h-100 overflow-hidden">

                                            <?php if(!empty($users['profile_image'])){ ?>

                                            <img src="assets/images/<?= $users['profile_image']; ?>"
                                                class="w-100 h-100 rounded-circle" style="object-fit:cover;">

                                            <?php } else { ?>

                                            <i class="fas fa-user text-primary fs-1"></i>

                                            <?php } ?>

                                        </label>

                                        <!-- CAMERA ICON -->
                                        <label for="profileInput"
                                            class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                            style="width:35px; height:35px; cursor:pointer;">

                                            <i class="fas fa-camera"></i>

                                        </label>

                                        <input type="file" id="profileInput" name="profile_image" hidden>

                                    </div>


                                    <div class="form-grp mb-3">

                                        <input type="text" name="name" class="form-control"
                                            value="<?= $users['fullName']; ?>" placeholder="Your Name" required>

                                    </div>


                                    <div class="form-grp mb-3">

                                        <input type="email" name="email" class="form-control"
                                            value="<?= $users['email']; ?>" placeholder="Your Email" required>

                                    </div>


                                    <div class="form-grp mb-4">

                                        <input type="text" name="mobile" class="form-control"
                                            value="<?= $users['mobileNo']; ?>" placeholder="Your Mobile Number"
                                            required>

                                    </div>


                                    <button type="submit" name="update" class="btn btn-primary w-100 py-2">

                                        Update

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>
                <div class="account-wrapper d-flex justify-content-center py-5 col-md-6">

                    <div class="account-content w-100" style="max-width:600px;">

                        <div class="card shadow border-0 rounded-4">

                            <div class="card-body p-4">

                                <h3 class="text-center mb-4">
                                    Change Password
                                </h3>

                                <form action="" method="POST">

                                    <div class="contact-form-wrap">

                                        <div class="form-grp mb-3">

                                            <input type="password" name="password" class="form-control"
                                                placeholder="Current Password" required>

                                        </div>

                                        <div class="form-grp mb-3">

                                            <input type="password" name="new_password" class="form-control"
                                                placeholder="New Password" required>

                                        </div>

                                        <div class="form-grp mb-4">

                                            <input type="password" name="confirm_password" class="form-control"
                                                placeholder="Confirm Password" required>

                                        </div>

                                        <button type="submit" name="update_password" class="btn btn-primary w-100 py-2">

                                            Update Password

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

        </main>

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