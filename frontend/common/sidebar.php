<?php
function activePage($page){
    return (strpos($_SERVER['PHP_SELF'], $page) !== false) ? 'active' : '';
}
?>
<?php

$id = $_SESSION['user_id'];


// GET USER DATA
$query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$query->execute([$id]);

$users = $query->fetch(PDO::FETCH_ASSOC);


if($_SERVER['REQUEST_METHOD'] == "POST"){

    $image_name = $users['profile_image'];

    if(!empty($_FILES['profile_image']['name'])){

        $image = $_FILES['profile_image']['name'];
        $tmp_name = $_FILES['profile_image']['tmp_name'];

        $image_name = time() . '_' . $image;
move_uploaded_file(
    $tmp_name,
    $_SERVER['DOCUMENT_ROOT'] . "/e_commerce_site/frontend/assets/img/images/" . $image_name
);
         }

    $update_query = $conn->prepare("
        UPDATE users 
        SET profile_image = ?
        WHERE id = ?
    ");

    $update_query->execute([
        $image_name,
        $id
    ]);

    $_SESSION['success'] = "Profile Updated Successfully";

   echo "<script>window.location.href='dashboard.php';</script>";
exit;
    exit;
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<div class="custom-sidebar">

    <div class="account-wrapper">

        <!-- SIDEBAR -->
        <div class="account-sidebar">

            <style>
            /* ================= WRAPPER ================= */

            .account-wrapper {
                display: flex;
                gap: 20px;
                align-items: flex-start;
            }

            /* ================= SIDEBAR DESKTOP ================= */

            .account-sidebar {
                width: 260px;
                min-width: 260px;
                background: #111827;
                border-radius: 0;
                overflow: hidden;
                box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
            }

            /* ================= PROFILE ================= */

            .account-profile {
                text-align: center;
                padding: 30px 15px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                position: relative;
            }

            .account-profile img {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                object-fit: cover;
                margin-bottom: 12px;
                border: 3px solid #2563eb;
            }

            .account-profile h4 {
                color: #fff;
                margin-bottom: 5px;
                font-size: 20px;
                font-weight: 600;
            }

            .account-profile span {
                color: #9ca3af;
                font-size: 14px;
            }

            /* ================= MENU ================= */

            .account-sidebar ul {
                margin: 0;
                padding: 0;
                list-style: none;
            }

            .account-sidebar ul li {
                display: block;
            }

            .account-sidebar ul li a {
                display: block;
                padding: 16px 22px;
                color: #d1d5db;
                text-decoration: none;
                font-size: 15px;
                font-weight: 500;
                transition: 0.3s;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }

            .account-sidebar ul li a:hover {
                background: #1f2937;
                color: #fff;
            }

            .account-sidebar ul li a.active {
                background: #2563eb;
                color: #fff;
            }

            .logout-btn {
                color: #f87171 !important;
            }

            .logout-btn:hover {
                background: #7f1d1d !important;
                color: #fff !important;
            }

            /* ================= UPLOAD ICON ================= */

            .upload-icon {
                position: absolute;
                top: 85px;
                left: 53%;
                transform: translateX(-50%);
                width: 32px;
                height: 32px;
                background: #2563eb;
                color: #fff;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                border: 2px solid #111827;
                font-size: 13px;
            }

            /* ================= CONTENT ================= */

            .account-content {
                flex: 1;
                min-width: 0;
            }

            /* ================= MOBILE VIEW ================= */

            @media (max-width: 768px) {

                .account-wrapper {
                    flex-direction: column;
                    gap: 15px;
                }

                .account-sidebar {
                    width: 100%;
                    min-width: 100%;
                }

                .account-profile {
                    padding: 18px 10px;
                }

                .account-profile img {
                    width: 65px;
                    height: 65px;
                }

                .account-profile h4 {
                    font-size: 18px;
                }

                .upload-icon {
                    top: 70px;
                    width: 28px;
                    height: 28px;
                    font-size: 11px;
                }

                /* MOBILE NAVBAR */

                .account-sidebar ul {
                    display: flex;
                    overflow-x: auto;
                    white-space: nowrap;
                    scrollbar-width: none;
                }

                .account-sidebar ul::-webkit-scrollbar {
                    display: none;
                }

                .account-sidebar ul li {
                    display: flex;
                    border-bottom: none;
                }

                .account-sidebar ul li a {
                    border-bottom: none;
                    border-right: 1px solid rgba(255, 255, 255, 0.08);
                    padding: 14px 16px;
                    font-size: 13px;
                }

                .account-sidebar ul li a:hover {
                    padding-left: 16px;
                }

                .account-content {
                    width: 100%;
                    padding: 0 !important;
                }
            }
            </style>

            <!-- PROFILE -->

            <div class="account-profile">

                <form action="" method="POST" enctype="multipart/form-data">

                    <label for="profileInput" style="cursor:pointer;">

                        <?php if(!empty($users['profile_image'])){ ?>

                        <img src="assets/img/images/<?php echo $users['profile_image']; ?>" alt="">

                        <?php } else { ?>

                        <img src="assets/img/images/avatar.png" alt="">

                        <?php } ?>

                    </label>

                    <input type="file"
                        id="profileInput"
                        name="profile_image"
                        style="display:none;"
                        onchange="this.form.submit();">

                </form>

                <label for="profileInput" class="upload-icon">
                    <i class="fas fa-camera"></i>
                </label>

                <h4>
                    <?php echo $_SESSION['user_name']; ?>
                </h4>

                <span>My Account</span>

            </div>

            <!-- MENU -->

            <ul>

                <li>
                    <a href="dashboard.php" class="<?= activePage('dashboard.php'); ?>">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="orders.php" class="<?= activePage('orders.php'); ?>">
                        My Orders
                    </a>
                </li>

                <li>
                    <a href="my-profile.php" class="<?= activePage('my-profile.php'); ?>">
                        My Profile
                    </a>
                </li>

                <li>
                    <a href="change-password.php" class="<?= activePage('change-password.php'); ?>">
                        Change Password
                    </a>
                </li>

                <li>
                    <a href="logout.php" class="logout-btn">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

        <!-- PAGE CONTENT -->
        <div class="account-content">