<?php
include("config/config.php");

if(isset($_POST['reset-password'])){

    $email = $_POST['email'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password != $confirm_password){
       $_SESSION['error'] = "Passwords do not match!";
    header("Location: ../frontend/login.php");
    }

    // secure password
    $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);


    $update = $conn->prepare("UPDATE users SET password=? WHERE email=?");

    $update->execute([$hashedPassword, $email]);
    if($result){
    $_SESSION['success'] = "Password reset successful!";
}else{
    $_SESSION['error'] = "Something went wrong!";
}

header("Location: ../frontend/login.php");
exit;

}
    




  ?>