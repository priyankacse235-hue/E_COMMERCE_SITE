<?php
include("config/config.php");

if(isset($_POST['register'])){

    $fullName         = trim($_POST['name']);
    $email           = trim($_POST['email']);
    $password        = trim($_POST['password']);
    $repeat_password = trim($_POST['repeat_password']);
    $role            =  "user";

    // Empty check
    if($fullName == "" || $email == "" || $password == "" || $repeat_password == ""){
        $_SESSION['error'] = "All fields are required";
        header("Location: ../frontend/login.php");
        exit;
       
    }

    // Password match check
    if($password != $repeat_password){
       $_SESSION['error'] = "Password and Confirm Password do not match";
        header("Location: ../frontend/login.php");
        exit;
    }

    // Email already exists check
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if($check->rowCount() > 0){
        $_SESSION['error'] = "Email already registered";
        header("Location: ../frontend/login.php");
        exit;
       
    }

    // Secure password hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $query = $conn->prepare("INSERT INTO users(fullName,email,password,role) VALUES(?,?,?,?)");

    $result = $query->execute([$fullName,$email,$hashedPassword,$role]);

    if($result){
        $_SESSION['success'] = "Registration Successful";
        header("Location: ../frontend/login.php");
        exit;
    }else{
        $_SESSION['error'] = "Something went wrong";
        header("Location: ../frontend/login.php");
        exit;
    }
}
?>