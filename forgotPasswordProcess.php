<?php

include "connection.php";
include "SMTP.php";
include "PHPMailer.php";
include "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if (isset($_GET["email"])) {

    $email = $_GET["email"];
    $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "'"); //get mail address from the database
    $n = $rs->num_rows;

    if ($n == 1) {

        $code = uniqid();
        Database::iud("UPDATE `user` SET `verification_code`='" . $code . "' WHERE `email`='" . $email . "'"); //updating new password

        //email sending
        $mail = new PHPMailer(true); // Initialize the PHPMailer object
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Gmail SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'contact.bigmate@gmail.com'; // Sender mail address
        $mail->Password = 'dqpedgfmxwdajyhg'; // sender's Gmail password(generated app password)
        $mail->SMTPSecure = 'ssl'; // Enable TLS
        $mail->Port = 465; // Port for TLS (587 for STARTTLS or 465 for SSL)

        $mail->setFrom('contact.bigmate@gmail.com', 'Reset Password');
        $mail->addReplyTo('contact.bigmate@gmail.com', 'Reset Password'); //Tuser's mail address
        $mail->addAddress($email); //get user's mail address
        $mail->isHTML(true);
        $mail->Subject = 'Bigmate Tech Forgot Password Verification code';
        $bodycontent ='<h2 style="color:green;">Your Verification Code is</h2> <h1 style="color:Blue;">' . $code . ' </h1>';
        $mail->Body = $bodycontent;

        //Confirming that the mail has been sent
        if (!$mail->send()) {
            echo 'Verification Code Sending Failed.';
        } else {
            echo 'Success';
        }

    } else {
        echo ("Invalid Email Address");
    }

} else {
    echo ("Please Enter Your E-mail Address in E-mail Faild.");
}
?>