<?php 
include("../backend/config/config.php"); 

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];


/* ================= BUY NOW OR CART FETCH ================= */

if(isset($_GET['buy_now'])){

    $product_id = $_GET['buy_now'];

    // SINGLE PRODUCT FETCH
    $query = $conn->prepare("
        SELECT 
            id as product_id,
            name,
            price as product_price
        FROM products
        WHERE id = ?
    ");

    $query->execute([$product_id]);

    $product = $query->fetch(PDO::FETCH_ASSOC);

    $cart = [];

    if($product){

        $product['quantity'] = 1;

        $cart[] = $product;
    }

}else{

    // NORMAL CART FETCH
    $query = $conn->prepare("
        SELECT 
            cart.product_id,
            cart.quantity,
            products.name,
            products.price AS product_price
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?
    ");

    $query->execute([$user_id]);

    $cart = $query->fetchAll(PDO::FETCH_ASSOC);
}


/* ================= PLACE ORDER ================= */

if(isset($_POST['place_order'])){

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $mobile  = $_POST['mobile'];
    $address = $_POST['address'];
    $city    = $_POST['city'];
    $pincode = $_POST['pincode'];

    $total = 0;

    // TOTAL CALCULATE
    foreach($cart as $item){

        $total += $item['product_price'] * $item['quantity'];
    }


    /* INSERT ORDER */
    $stmt = $conn->prepare("
        INSERT INTO orders 
        (
            user_id,
            full_name,
            email,
            mobile,
            address,
            city,
            pincode,
            total_amount,
            order_status,
            payment_status,
            created_at
        )
        VALUES 
        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        $user_id,
        $name,
        $email,
        $mobile,
        $address,
        $city,
        $pincode,
        $total,
        'Pending',
        'Unpaid'
    ]);


    $order_id = $conn->lastInsertId();


    /* INSERT ORDER ITEMS */
    foreach($cart as $item){

        $stmtItem = $conn->prepare("
            INSERT INTO order_items 
            (
                order_id,
                product_id,
                product_name,
                product_price,
                quantity,
                subtotal
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmtItem->execute([
            $order_id,
            $item['product_id'],
            $item['name'],
            $item['product_price'],
            $item['quantity'],
            $item['product_price'] * $item['quantity']
        ]);
    }


    /* CLEAR CART ONLY WHEN NORMAL CART ORDER */
    if(!isset($_GET['buy_now'])){

        $clear = $conn->prepare("
            DELETE FROM cart 
            WHERE user_id = ?
        ");

        $clear->execute([$user_id]);
    }


    $_SESSION['success'] = "Order placed successfully 🎉";

    header("Location: shop.php");
    exit;
}

?>

<!doctype html>
<html lang="en">
<!--begin::Head-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<head>
    <title> Check-out Page</title>
 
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


        <div class="container my-5">

            <h3 class="mb-4 text-center">Checkout Page</h3>

            <div class="row">

                <!-- LEFT SIDE: USER DETAILS -->
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            Delivery Details
                        </div>

                        <div class="card-body">

                            <form action="" method="POST">

                                <div class="mb-3">
                                    <label>Full Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label>Mobile</label>
                                    <input type="text" name="mobile" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label>Address</label>
                                    <textarea name="address" class="form-control" required></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>City</label>
                                        <input type="text" name="city" class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Pincode</label>
                                        <input type="text" name="pincode" class="form-control" required>
                                    </div>
                                </div>


                                <button type="submit" name="place_order"
                                    class="btn btn-success w-100 d-flex justify-content-center align-items-center">
                                    Place Order
                                </button>

                        </div>
                    </div>
                </div>


                <!-- RIGHT SIDE: ORDER SUMMARY -->
                <div class="col-md-6">

                    <div class="card shadow-sm">

                        <div class="card-header bg-dark text-white">
                            Order Summary
                        </div>

                        <div class="card-body">

                            <div class="shop-cart-info">

                                <div class="table-responsive">

                                    <table class="table table-bordered align-middle">

                                        <thead>

                                            <tr>

                                                <th>Product</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Subtotal</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            <?php
                            $total = 0;

                            foreach($cart as $item){

                                $subtotal = $item['product_price'] * $item['quantity'];

                                $total += $subtotal;
                            ?>

                                            <tr>

                                                <td>

                                                    <div class="d-flex align-items-center">


                                                        <?php echo $item['name']; ?>
                                                        </span>

                                                    </div>

                                                </td>

                                                <td>
                                                    ₹<?php echo $item['product_price']; ?>
                                                </td>

                                                <td>
                                                    <?php echo $item['quantity']; ?>
                                                </td>

                                                <td>
                                                    ₹<?php echo $subtotal; ?>
                                                </td>

                                            </tr>

                                            <?php } ?>

                                        </tbody>

                                    </table>

                                </div>

                            </div>


                            <!-- TOTALS -->
                            <div class="shop-cart-totals mt-4">

                                <h4 class="mb-3">
                                    Cart Totals
                                </h4>

                                <table class="table table-bordered">

                                    <tbody>

                                        <tr>

                                            <th width="50%">
                                                Subtotal
                                            </th>

                                            <td>
                                                ₹<?php echo $total; ?>
                                            </td>

                                        </tr>

                                        <tr>

                                            <th>
                                                Shipping
                                            </th>

                                            <td>
                                                Free Delivery
                                            </td>

                                        </tr>

                                        <tr>

                                            <th>
                                                Total
                                            </th>

                                            <td>

                                                <strong>
                                                    ₹<?php echo $total; ?>
                                                </strong>

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>
    </main>
    <!-- main-area-end -->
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