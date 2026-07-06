<?php
session_start();


    if(isset($_SESSION['error'])){
    echo "<p style='color:red'>" . $_SESSION['error'] . "</p>";
    unset($_SESSION['error']);
}


if (!defined("FRONTEND_BASE_URL")) {
    define("FRONTEND_BASE_URL", "http://localhost/e_commerce_site/frontend/");
}

if (!defined("BACKEND_BASE_URL")) {
    define("BACKEND_BASE_URL", "http://localhost/e_commerce_site/backend/");
}

$host="localhost";
$username="root";
$password="Priyanka@7880";

$conn= new PDO("mysql:host=$host;dbname=e_commerce_site",$username,$password);
$conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

?>