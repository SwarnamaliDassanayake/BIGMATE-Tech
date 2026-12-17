<?php

session_start();
include "connection.php";

if(isset($_SESSION["user"])){

    $order_id = $_POST["order"];
    $oroduct = $_POST["id"];
    $mail = $_POST["email"];
    $amount = $_POST["amount"];
    $qty = $_POST["quantity"];

    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='".$oroduct."'");
    $product_data = $product_rs->fetch_assoc();

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `invoice`(`id`,`date`,`total`,`quantity`,`product_id`,`user_email`) 
    VALUES ('".$order_id."','".$date."','".$amount."','".$qty."','0','".$oroduct."','".$mail."')");

    echo ("success");

}

?>