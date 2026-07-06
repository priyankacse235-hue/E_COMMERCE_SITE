<?php
include("../backend/config/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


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
    if(password_verify($password, $user['password'])){

        // CHECK CONFIRM PASSWORD
        if($new_password == $confirm_password){

            // HASH NEW PASSWORD
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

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

    header("Location: change-password.php");
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Change Password</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
    .toast-success{
    background-color:#51A351 !important;
}
.toast-error{
    background-color:#BD362F !important;
}
</style>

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

<body>

<?php include("common/header.php"); ?>

<main>

<section class="breadcrumb-area tg-motion-effects breadcrumb-bg"
data-background="assets/img/bg/dashboard.png">

    <div class="container">

        <div class="row">

            <div class="col-lg-12">

                <div class="breadcrumb-content">

                    <nav aria-label="breadcrumb">

                        <ol class="breadcrumb">

                            <li class="breadcrumb-item">
                                <a href="index.php">Home</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Change Password
                            </li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </div>

</section>
<?php include("common/sidebar.php"); ?>




<div class="account-wrapper d-flex justify-content-center py-5 w-100">

    <div class="account-content w-100" style="max-width:600px;">

        <div class="card shadow border-0 rounded-4">

            <div class="card-body p-4">

                <h3 class="text-center mb-4">
                    Change Password
                </h3>

                <form action="" method="POST">

                    <div class="contact-form-wrap">

                        <div class="form-grp mb-3">

                            <input type="password"
                                name="password"
                                class="form-control"
                                placeholder="Current Password"
                                required>

                        </div>

                        <div class="form-grp mb-3">

                            <input type="password"
                                name="new_password"
                                class="form-control"
                                placeholder="New Password"
                                required>

                        </div>

                        <div class="form-grp mb-4">

                            <input type="password"
                                name="confirm_password"
                                class="form-control"
                                placeholder="Confirm Password"
                                required>

                        </div>

                        <button type="submit"
                            name="update_password"
                            class="btn btn-primary w-100 py-2 justify-content-center ">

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


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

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



<?php if(isset($_SESSION['success'])){ ?>

<script>
toastr.success("<?= $_SESSION['success']; ?>");
</script>

<?php
unset($_SESSION['success']);
}
?>


<?php if(isset($_SESSION['error'])){ ?>

<script>
toastr.error("<?= $_SESSION['error']; ?>");
</script>

<?php
unset($_SESSION['error']);
}
?>

</body>
</html>