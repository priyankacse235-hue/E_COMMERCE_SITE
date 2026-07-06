<?php
include("config/config.php");   // DB connection + session_start()

if(isset($_POST['login-submit'])){

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Empty check
    if($email == "" || $password == ""){
        $_SESSION['error'] = "Email and Password are required";
        header("Location: ../frontend/login.php");
        exit;
    }

    // User check by email
    $query = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $query->execute([$email]);

    if($query->rowCount() == 0){
        $_SESSION['error'] = "Email not found";
        header("Location: ../frontend/login.php");
        exit;
    }

    $user = $query->fetch(PDO::FETCH_ASSOC);

    // Password verify
    if(password_verify($password, $user['password'])){

        // Session store after login
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['fullName'];
        $_SESSION['user_email']= $user['email'];

        $_SESSION['success'] = "Login Successful";

        header("Location: ../frontend/dashboard.php"); // home page
        exit;

    }else{
        $_SESSION['error'] = "Wrong Password";
        header("Location: ../frontend/login.php");
        exit;
    }
}
?>