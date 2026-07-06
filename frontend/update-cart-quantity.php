<?php

include("../backend/config/config.php");

$cart_id = $_POST['cart_id'];

$quantity = $_POST['quantity'];

$query = $conn->prepare("
    UPDATE cart 
    SET quantity = ?
    WHERE id = ?
");

$query->execute([
    $quantity,
    $cart_id
]);

echo "success";

?>