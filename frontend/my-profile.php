<?php
include("../backend/config/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$id = $_SESSION['user_id'];


// UPDATE PROFILE
if(isset($_POST['update'])){

    $name   = $_POST['name'];
    $gender = $_POST['gender'];
    $email  = $_POST['email'];
    $mobile = $_POST['mobile'];
     
    

    $update_query = $conn->prepare("
        UPDATE users 
        SET 
            fullName = ?, 
            gender = ?, 
            email = ?, 
            mobileNo = ?
 
        WHERE id = ?
    ");

    $update_query->execute([
        $name,
        $gender,
        $email,
        $mobile,
        
        $id
    ]);

    $_SESSION['success'] = "Profile Updated Successfully";

    header("Location: my-profile.php");
    exit;
}


$id = $_SESSION['user_id'];

$query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$query->execute([$id]);

$users = $query->fetch(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Account</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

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

        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/dashboard.png">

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
                                        My Account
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

                        <h3 class="mb-4 text-center">My Account</h3>

                        <form action="" method="POST">

                            <input type="hidden" name="id" value="<?= $users['id'] ?? ''; ?>">

                            <div class="contact-form-wrap">

                                <div class="form-grp mb-3">
                                    <input type="text" name="name" class="form-control"
                                        value="<?= $users['fullName'] ?? ''; ?>" placeholder="Your Name *" required>
                                </div>

                                <div class="mb-3">

                                    <label class="mb-2 fw-semibold">
                                        Your Gender:
                                    </label><br>

                                    <span class="me-3">
                                        <input type="radio" name="gender" value="male"
                                            <?= (($users['gender'] ?? '') == 'male') ? 'checked' : ''; ?>>
                                        Male
                                    </span>

                                    <span class="me-3">
                                        <input type="radio" name="gender" value="female"
                                            <?= (($users['gender'] ?? '') == 'female') ? 'checked' : ''; ?>>
                                        Female
                                    </span>

                                    <span>
                                        <input type="radio" name="gender" value="other"
                                            <?= (($users['gender'] ?? '') == 'other') ? 'checked' : ''; ?>>
                                        Other
                                    </span>

                                </div>

                                <div class="form-grp mb-3">
                                    <input type="email" name="email" class="form-control"
                                        value="<?= $users['email'] ?? ''; ?>" placeholder="Your Email *" required>
                                </div>

                                <div class="form-grp mb-4">
                                    <input type="text" name="mobile" class="form-control"
                                        value="<?= $users['mobileNo'] ?? ''; ?>" placeholder="Your Mobile Number *"
                                        required>
                                </div>

                                <button type="submit" name="update"
                                    class="btn btn-primary justify-content-center w-100 py-2">

                                    Update

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <?php include("common/footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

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


</html>