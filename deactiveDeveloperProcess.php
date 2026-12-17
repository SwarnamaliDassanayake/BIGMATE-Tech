<?php

session_start();
include "connection.php";

$email = $_SESSION["user"]["email"];

$user_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "'");

if ($user_rs->num_rows == 1) {

    $developer_rs = Database::search("SELECT * FROM `developer` WHERE `user_email`='" . $email . "'");

    if ($developer_rs->num_rows == 1) { 

        Database::iud("UPDATE `developer` SET `portfolio_link`='' ,`verification_code`='' ,`status`='2' WHERE `user_email`='" . $email . "'");
        echo ('Thank you for joining with BIGMATE developers!');
    } else {
        echo ('You are not registered as a developer.');
    }

} else {
    echo ("Please register as a user first.");
}

?>
