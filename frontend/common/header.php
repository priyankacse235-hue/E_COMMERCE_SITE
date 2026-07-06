<?php
//include($_SERVER['DOCUMENT_ROOT'].'/e_commerce_site/backend/config/config.php');
// include("../backend/config/config.php");
$query = $conn->query("SELECT * FROM category");
$categories = $query->fetchAll(PDO::FETCH_ASSOC);


$stmt = $conn->prepare("SELECT * FROM products");
$stmt->execute();
$searchProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- header-area -->
<header class="transparent-header">
    <div class="header-top-wrap ">
        <div class="container custom-container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-8">
                    <div class="header-top-left">
                        <ul class="list-wrap">
                            <li class="header-location">
                                <i class="fas fa-map-marker-alt"></i>
                                Akouri, Naigarhi, Madhya Pradesh, India
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:shubhamchaurasiya734@gmail.com">shubhamchaurasiya734@gmail.com</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-4">
                    <div class="header-top-right">
                        <div class="header-top-menu">
                            <ul class="list-wrap">

                                <li><a href="contact.php">Contact</a></li>
                            </ul>
                        </div>
                        <div class="header-top-social">
                            <ul class="list-wrap">
                                <li><a href="https://www.facebook.com/shubham.chaurasiya.3557"><i
                                            class="fab fa-facebook-f"></i></a></li>
                                <li><a href="https://www.instagram.com/drx_shubham_2204/?hl=en"><i
                                            class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="sticky-header" class="menu-area">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">


                    <div class="menu-wrap">
                        <div class="mobile-nav-toggler"><i class="fas fa-bars"></i></div>


                        <nav class="menu-nav">


                            <div class="logo" id="siteLogo">
                                <a href="index.php"><img src="assets/img/logo/logo12.png" alt="Logo">
                                </a>

                            </div>

                            <div class="navbar-wrap main-menu d-none d-lg-flex">
                                <ul class="navigation">
                                  <li class="active"><a href="index.php">Home</a>
                                    </li>

                                    <li><a href="shop.php">SHOP</a>

                                    <li class="menu-item-has-children"><a href="javascript:void(0);">CATEGORY</a>

                                        <ul class="sub-menu category-tabs">
                                            <?php foreach($categories as $row){ ?>
                                            <li>
                                                <a href="category.php?id=<?= $row['id']; ?>">
                                                    <?= $row['name']; ?>
                                                </a>
                                            </li>
                                            <?php } ?>
                                        </ul>


                                    <li><a href="about.php">ABOUT US</a></li>
                                    <li><a href="contact.php">Contact</a></li>
                                </ul>
                            </div>

                            <div class="header-action ">
                                <div class="header-action mt-2 mt-lg-0">
                                    <!-- <ul class=" list-wrap"> -->
                                    <ul class="list-wrap d-flex align-items-center justify-content-end mb-0">


                                        <!-- <li class="position-relative d-flex align-items-center me-0 pe-0"> -->
                                        <li class="position-relative d-flex align-items-center">
                                            <!-- <li class="position-relative d-flex align-items-center search-li"> -->

                                            <a href="javascript:void(0);" onclick="toggleSearch(); return false;"
                                                class="custom-search-toggle">

                                                <i class="flaticon-search"></i>

                                            </a>

                                            <!-- Search Box -->
                                            <form action="search.php" method="GET" id="searchBox"
                                                class="d-none position-absolute end-0 z-3"
                                                style="min-width:230px; top:45px;">

                                                <input type="text" id="searchInput" name="search"
                                                    class="form-control form-control-sm"
                                                    placeholder="Search products..." autocomplete="off">
                                                <ul id="suggestions" class="list-group position-absolute w-100 d-none"
                                                    style="z-index:999;"></ul>

                                            </form>

                                            <script>
                                            const products =
                                                <?= json_encode($searchProducts, JSON_UNESCAPED_UNICODE); ?>;

                                            const searchBox = document.getElementById("searchBox");
                                            const searchInput = document.getElementById("searchInput");
                                            const suggestions = document.getElementById("suggestions");

                                            /* toggle */

                                            function toggleSearch() {
                                                searchBox.classList.toggle("d-none");
                                                suggestions.classList.add("d-none");

                                                if (!searchBox.classList.contains("d-none")) {
                                                    setTimeout(() => searchInput.focus(), 100);
                                                }
                                            }

                                            /* LIVE SEARCH */
                                            searchInput.addEventListener("keyup", function() {

                                                let val = this.value.toLowerCase().trim();
                                                suggestions.innerHTML = "";

                                                if (val === "") {
                                                    suggestions.classList.add("d-none");
                                                    return;
                                                }

                                                let found = products.filter(p =>
                                                    p.name.toLowerCase().includes(val)
                                                );

                                                if (found.length > 0) {
                                                    suggestions.classList.remove("d-none");

                                                    found.forEach(p => {
                                                        suggestions.innerHTML += `
                <li class="list-group-item">
                    <a href="search.php?search=${encodeURIComponent(p.name)}"
                       style="text-decoration:none;color:#000;">
                        ${p.name}
                    </a>
                </li>
            `;
                                                    });

                                                } else {
                                                    suggestions.classList.add("d-none");
                                                }
                                            });

                                            /* close outside */
                                            document.addEventListener("click", function(e) {
                                                if (!searchBox.contains(e.target) &&
                                                    !e.target.closest(".custom-search-toggle")) {
                                                    searchBox.classList.add("d-none");
                                                    suggestions.classList.add("d-none");
                                                }
                                            });
                                            </script>

                                        <li class="header-shop-cart">


                                            <?php

$cartCount = 0;

if(isset($_SESSION['user_id'])){

    $user_id = $_SESSION['user_id'];

    $query = $conn->prepare("SELECT COUNT(*) AS total FROM cart WHERE user_id = ?");

    $query->execute([$user_id]);

    $data = $query->fetch(PDO::FETCH_ASSOC);

    $cartCount = $data['total'];
}

?>

                                            <a href="my-cart.php">
                                                <i class="flaticon-shopping-basket"></i>

                                                <span class="cart-count">
                                                    <?= $cartCount ?>
                                                </span>
                                            </a>

                                        </li>

                                        <li>

                                            <?php if(isset($_SESSION['user_id'])){ ?>

                                            <a href="dashboard.php" class="btn d-none d-lg-inline-block"
                                                style="color:white;">
                                                My Account
                                            </a>

                                            <a href="logout.php" class="btn d-none d-lg-inline-block"
                                                style="color:white;">
                                                Logout
                                            </a>

                                            <?php } else { ?>

                                            <!-- <a href="login.php" class="btn" style="color:white;">Login/Register</a> -->
                                        <li class="ms-2 ms-md-0">

                                            <!-- Desktop -->
                                            <a href="login.php" class="btn d-none d-md-inline-block"
                                                style="color:white;">
                                                Login/Register
                                            </a>



                                        </li>
                                        <?php } ?>
                                        </li>


                                    </ul>
                                </div>
                        </nav>
                    </div>


                    <!-- Mobile Menu  -->
                    <div class="mobile-menu">
                        <nav class="menu-box">
                            <div class="close-btn"><i class="fas fa-times"></i></div>

                            <!-- THIS IS IMPORTANT -->
                            <div class="menu-outer"></div>

                            <div class="mobile-menu">
                                <nav class="menu-box">

                                    <div class="close-btn">
                                        <i class="fas fa-times"></i>
                                    </div>

                                    <div class="nav-logo">
                                        <a href="index.php">
                                            <img src="assets/img/logo/logo12.png" alt="">
                                        </a>
                                    </div>

                                    <div class="menu-outer"></div>

                                    <div class="social-links">
                                        <!-- <div class="mobile-login-btn text-center mt-4">

                                            <?php if(isset($_SESSION['user_id'])){ ?>

                                            <a href="dashboard.php" class="btn mb-2">
                                                My Account
                                            </a>

                                            <a href="logout.php" class="btn">
                                                Logout
                                            </a>

                                            <?php } else { ?>

                                            <a href="login.php" class="btn">
                                                Login / Register
                                            </a>

                                            <?php } ?>

                                        </div> -->
                                        <div class="mobile-login-btn text-center mt-4">

                                            <?php if(isset($_SESSION['user_id'])){ ?>

                                            <a href="dashboard.php" class="btn mb-2">
                                                My Account
                                            </a>

                                            <a href="logout.php" class="btn">
                                                Logout
                                            </a>

                                            <?php } else { ?>

                                            <a href="login.php" class="btn">
                                                Login / Register
                                            </a>

                                            <?php } ?>

                                        </div>
                                        <div class="mobile-login-btn text-center mt-4">



                                            <ul class="clearfix list-wrap">
                                                <li>
                                                    <a href="https://www.facebook.com/shubham.chaurasiya.3557">
                                                        <i class="fab fa-facebook-f"></i>
                                                    </a>
                                                </li>

                                                <li>
                                                    <a href="https://www.instagram.com/drx_shubham_2204/?hl=en">
                                                        <i class="fab fa-instagram"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>

                                </nav>
                            </div>

                        </nav>
                    </div>

                    <div class="menu-backdrop"></div>

                </div>
            </div>
        </div>
    </div>

    <!-- header-search -->

    <div class="search-popup-wrap" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="search-wrap text-center">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="search-form">
                            <form action="#">
                                <input type="text" placeholder="Enter your keyword...">
                                <button class="search-btn"><i class="flaticon-search"></i></button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="search-backdrop"></div>

    <!-- header-search-end -->


</header>
<!-- header-area-end -->
<style>
@media (max-width: 991px) {

    .menu-wrap {
        position: relative;
    }

    .header-action {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        margin: 2px !important;
    }

    .header-action .list-wrap {
        margin: 2px !important;
        padding: 2px !important;
    }

    .header-action li {
        margin: 3px !important;
        padding: 2px !important;
    }

}
</style>