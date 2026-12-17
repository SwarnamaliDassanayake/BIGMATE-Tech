<?php

include "connection.php";

if(isset($_GET["quantity"]) & isset($_GET["id"])){

    $quantity = $_GET["quantity"];
    $cart_id = $_GET["id"];

    Database::iud("UPDATE `cart` SET `quantity`='".$quantity."' WHERE `id`='".$cart_id."'");
    echo ("Updated");

}else{
    echo ("Something went wrong.");
}

?>