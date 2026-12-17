<?php

session_start();
include "connection.php";

if(isset($_SESSION["user"])){

    $mail = $_SESSION["user"]["email"];
    $pid = $_POST["pid"];
    $type = $_POST["t"];
    $feed = $_POST["f"];

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `feedback`(`type_id`,`date`,`feedback`,`product_id`,`user_email`) VALUES 
    ('".$type."','".$date."','".$feed."','".$pid."','".$mail."')");

    echo ("success");

}

?>