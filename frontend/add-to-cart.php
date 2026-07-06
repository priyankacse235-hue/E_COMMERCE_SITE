<?php

include("../backend/config/config.php");

if(isset($_GET['id'])){

    $product_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // check product already in cart
    $check = $conn->prepare("
        SELECT id FROM cart 
        WHERE user_id = ? AND product_id = ?
    ");
    $check->execute([$user_id, $product_id]);

    if($check->rowCount() > 0){

        // already exists → update quantity
        $update = $conn->prepare("
            UPDATE cart 
            SET quantity = quantity + 1 
            WHERE user_id = ? AND product_id = ?
        ");
        $update->execute([$user_id, $product_id]);

        $_SESSION['error'] ="";
        header("Location: my-cart.php?id=$product_id");
    exit;

    }else{

        // new product → insert
        $insert = $conn->prepare("
            INSERT INTO cart(user_id, product_id, quantity)
            VALUES(?, ?, 1)
        ");
        $insert->execute([$user_id, $product_id]);

        $_SESSION['success'] = "Product added to cart";
    }

    header("Location: product-details.php?id=$product_id");
    exit;
}
?>