<?php
include("config/config.php");
// require '../../vendor/autoload.php';
require __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
if (isset($_POST['send_otp'])){

    $email = trim($_POST['email']);
    $email = strtolower($email);

    $query = $conn->prepare("SELECT * FROM users WHERE email=?");
    $query->execute([$email]);
    $user = $query->fetch();

    if($user){

        $otp = rand(100000,999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        $update = $conn->prepare("UPDATE users SET otp=?, otp_expiry=? WHERE email=?");
        $update->execute([$otp, $expiry, $email]);

        //  EMAIL SEND (must be active)
        // require 'vendor/autoload.php'
        // ;
     require __DIR__ . '/../vendor/autoload.php';

        //$mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'priyanka.cse235@gmail.com';
        $mail->Password = 'rqgl rdzq azrl zevh';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('priyanka.cse235@gmail.com', 'My Website');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "OTP Verification";
        $mail->Body = "Your OTP is: <b>$otp</b>";

        if(!$mail->send()){
             $_SESSION['error'] = "Mailer Error: " . $mail->ErrorInfo;
    header("Location: ../frontend/login.php"); // ya forgot-password page
    exit;
        }

        //  redirect to verify page
        header("Location: ../frontend/verify-otp.php?email=$email");
        exit;

    } else {
    $_SESSION['error'] = "Email not found!";
    header("Location: ../frontend/login.php");

    }
}elseif(isset($_POST['verify-otp'])){

    $email = $_POST['email'];
    $otp = $_POST['otp'];

    $query = $conn->prepare("SELECT otp, otp_expiry FROM users WHERE email=?");
    $query->execute([$email]);
    $data = $query->fetch(PDO::FETCH_ASSOC);

    if($data){

        $current_time = date("Y-m-d H:i:s");

        if($otp == $data['otp']){

            if($current_time <= $data['otp_expiry']){

                // success
                header("Location: ../frontend/reset-password.php?email=$email");
                exit;

            } else {
                 $_SESSION['error'] = "OTP Expired!";
    header("Location: ../frontend/verify-otp.php?email=$email");
    exit;
            }

        } else {
             $_SESSION['error'] = "Invalid OTP!";
    header("Location: ../frontend/verify-otp.php?email=$email");
    exit;
        }

    } else {
    $_SESSION['error'] = "User not found!";
    header("Location: ../frontend/login.php");
    exit;
    }
}
?>
