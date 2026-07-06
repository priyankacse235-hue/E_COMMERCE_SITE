<?php
include("../backend/config/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit; 
}

$user_id = $_SESSION['user_id'];

/* DELETE PRODUCT */
if(isset($_GET['remove'])){

    $id = $_GET['remove'];

    $query = $conn->prepare("
        DELETE FROM cart 
        WHERE id = ? AND user_id = ?
    ");

    $query->execute([$id, $user_id]);

    header("Location: my-cart.php");
    exit;
}

$query = $conn->prepare("
    SELECT 
        cart.id,
        cart.quantity,
        products.name,
        products.price,
        products.image
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
");

$query->execute([$user_id]);

$cart = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <title> My Order Page</title>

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



<!--end::Head-->
<!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <?php include("common/header.php"); ?>


    <!-- Scroll-top-end-->
    <!-- main-area -->
    <main>

        <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="assets/img/bg/cart.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-content">
                            <h2 class="title">
                            </h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">My Cart
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <style>
        /* ================= CART WRAPPER ================= */
        .shop-cart-info {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.06);
        }

        /* ================= TABLE STYLE ================= */
        .shop-cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .shop-cart-table thead {
            background: #111827;
            color: #fff;
        }

        .shop-cart-table th {
            padding: 15px;
            font-size: 15px;
            text-align: center;
            white-space: nowrap;
        }

        .shop-cart-table td {
            padding: 15px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid #eee;
        }

        /* ================= PRODUCT IMAGE ================= */
        .product-thumbnail img {
            border-radius: 8px;
            object-fit: cover;
        }

        /* ================= REMOVE BUTTON ================= */
        .product-remove .remove {
            color: red;
            font-size: 18px;
            text-decoration: none;
        }

        /* ================= QUANTITY ================= */
        .input-counter {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .input-counter span {
            cursor: pointer;
            background: #f3f4f6;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        /* ================= COUPON SECTION ================= */
        .coupon {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .coupon input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            flex: 1;
            min-width: 180px;
        }

        .apply-coupon-btn {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .apply-coupon-btn:hover {
            background: #1d4ed8;
        }

        /* ================= CART TOTAL BOX ================= */
        .shop-cart-totals {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.06);
        }

        .shop-cart-totals h2 {
            margin-bottom: 15px;
            font-size: 22px;
        }

        /* ================= TABLE BORDER ================= */
        .table-bordered td,
        .table-bordered th {
            border: 1px solid #eee !important;
        }

        /* ================= CHECKOUT BUTTON ================= */
        .btn-theme {
            background: #16a34a;
            color: #fff;
            padding: 12px 20px;
            border-radius: 6px;
            display: inline-block;
            text-decoration: none;
        }

        .btn-theme:hover {
            background: #15803d;
        }

        /* ================= RESPONSIVE ================= */
        @media(max-width:768px) {
            .coupon {
                flex-direction: column;
                align-items: stretch;
            }

            .shop-cart-table th,
            .shop-cart-table td {
                font-size: 13px;
                padding: 10px;
            }
        }
        </style>
        <?php
 
 
?>
        <div class="col-lg-12">

            <div class="shop-cart-info">
                <form class="woocommerce-cart-form table-responsive">
                    <table class="shop-cart-table cart-table">
                        <thead>
                            <tr>
                                <th>Remove</th>
                                <th>Thumbnail</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($cart as $item){ ?>
                            <tr data-cart-id="28">

                                <td>
                                    <a href="?remove=<?= $item['id']; ?>" onclick="return checkDelete();">
                                        <i class="fas fa-times"></i>
                                    </a>

                                </td>
                                <td class="product-thumbnail">
                                    <img src="<?= BACKEND_BASE_URL ?>/assets/images/<?php echo $item['image']; ?>"
                                        width="100">
                                </td>
                                <td>
                                    <?php echo $item['name']; ?>
                                </td>
                                <td class="product-price">₹<?php echo $item['price']; ?></td>
                                

                                <td class="product-quantity">

                                    <div class="input-counter d-flex align-items-center gap-2">

                                        <!-- MINUS -->
                                        <span class="minus-btn btn btn-sm btn-danger" data-id="<?= $item['id']; ?>"
                                            style="color:black; cursor:pointer;">

                                            <i class="fas fa-minus"></i>

                                        </span>

                                        <!-- QUANTITY -->
                                        <input type="number" class="quantity-input form-control text-center"
                                            value="<?= $item['quantity']; ?>" readonly style="width:70px;">

                                        <!-- PLUS -->
                                        <span class="plus-btn btn btn-sm btn-success" data-id="<?= $item['id']; ?>"
                                            style="color:black; cursor:pointer;">

                                            <i class="fas fa-plus"></i>

                                        </span>

                                    </div>

                                </td>
                                <td class="product-subtotal">
                                    <span
                                        class="subtotal-amount">₹<?php echo $item['price'] * $item['quantity']; ?></span>
                                </td>
                            </tr>
                            <?php } ?>
                            <tr>
                                <td colspan="6" class="actions">
                                    <div class="coupon">
                                        <input type="text" placeholder="Coupon code" id="coupon-code"
                                            fdprocessedid="wb6wh">
                                        <button type="button" class="apply-coupon-btn" fdprocessedid="73n2z">Apply
                                            coupon</button>
                                        <a href="shop.php" class="btn btn-theme">Continue
                                            Shopping</a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>
            </div>

            <div class="shop-cart-totals mt-50">
                <h2>Cart totals</h2>
                <div class="table-responsive table-bordered">

                    <?php
$total = 0;

foreach($cart as $item){

    $quantity = $item['quantity'];

    $subtotal = $item['price'] * $quantity;

    $total += $subtotal;
}
?>

                    <table class="table">
                        <tbody>

                            <tr>
                                <th scope="row">Subtotal</th>
                                <td class="cart-subtotal">₹<?php echo $total; ?></td>
                            </tr>

                            <tr>
                                <th scope="row">Shipping</th>
                                <td>
                                    <p>
                                        <span class="cart-shipping text-success">
                                            Free Delivery
                                        </span>
                                    </p>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">Total</th>
                                <td class="cart-total">₹<?php echo $total; ?></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
                
                <div class="proceed-checkout mt-3 text-end">
                    <a href="check-out.php" class="btn btn-theme btn-lg">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>


    </main>
    <!-- main-area-end -->
    <?php include("common/footer.php"); ?>
    <!-- JS here -->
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
    $(document).ready(function() {


        // PLUS BUTTON
        $('.plus-btn').click(function() {

            let button = $(this);

            let cart_id = button.data('id');

            let input = button.siblings('.quantity-input');

            let quantity = parseInt(input.val());

            quantity++;

            updateQuantity(cart_id, quantity, input);

        });



        // MINUS BUTTON
        $('.minus-btn').click(function() {

            let button = $(this);

            let cart_id = button.data('id');

            let input = button.siblings('.quantity-input');

            let quantity = parseInt(input.val());

            if (quantity > 1) {

                quantity--;

                updateQuantity(cart_id, quantity, input);

            }

        });




        // UPDATE FUNCTION
        function updateQuantity(cart_id, quantity, input) {

            $.ajax({

                url: 'update-cart-quantity.php',

                type: 'POST',

                data: {
                    cart_id: cart_id,
                    quantity: quantity
                },

                success: function(response) {

                    input.val(quantity);

                    location.reload();

                }

            });

        }

    });
    </script>
</body>


<!-- Mirrored from themegenix.net/html/bemet/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 20 May 2025 13:17:26 GMT -->

</html>