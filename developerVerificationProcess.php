<?php
include "connection.php";
require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";
use PHPMailer\PHPMailer\PHPMailer;

if (isset($_POST["email"])) {
    $email = $_POST["email"];
    $admin_rs = Database::search("SELECT * FROM `developer` WHERE `user_email`='$email'");
    $admin_num = $admin_rs->num_rows;
    $admin_data = $admin_rs->fetch_assoc();
    if ($admin_num > 0 && $admin_data["status"] == 1) {
        $verification = uniqid();
        Database::iud("UPDATE `developer` SET `verification_code`='$verification' WHERE `user_email`='$email'");
        // Initialize the PHPMailer object
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Gmail SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'contact.bigmate@gmail.com'; // Sender mail address
        $mail->Password = 'dqpedgfmxwdajyhg'; // sender's Gmail password(generated app password)
        $mail->SMTPSecure = 'ssl'; // Enable SSL
        $mail->Port = 465; // Port for SSL
        $mail->setFrom('contact.bigmate@gmail.com', 'Developer Login');
        $mail->addReplyTo('contact.bigmate@gmail.com', 'Developer Login');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Bigmate Tech Developer Login Verification code';
        $bodycontent = '<h2 style="color:green;">Your Verification Code is</h2> <h1 style="color:Blue;">' . $verification . ' </h1>';
        $mail->Body = $bodycontent;
        echo 'Success';
    } else {
        echo ("Please activate your developer account.");
    }
} else {
    echo ("Email field should not be empty.");
}
?>