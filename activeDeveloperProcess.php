<?php

session_start();
include "connection.php";

$email = $_SESSION["user"]["email"];
$portfolio = $_POST["portfolio"];

$user_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "'");

if ($user_rs->num_rows == 1) {

    $developer_rs = Database::search("SELECT * FROM `developer` WHERE `user_email`='" . $email . "'");

    if ($developer_rs->num_rows == 0) { 

        Database::iud("INSERT INTO `developer` (`user_email`, `portfolio_link`, `status`) VALUES ('".$email."', '".$portfolio."', '1')");
        echo ('Welcome to BIGMATE developers...');
    } else {
        Database::iud("UPDATE `developer` SET `portfolio_link`='".$portfolio."' ,`status`='1' WHERE `user_email`='" . $email . "'");
        echo ('Welcome to BIGMATE developers...');
    }

} else {
    echo ("Please register as a user first.");
}

?>
