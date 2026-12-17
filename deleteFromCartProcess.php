<?php

include "connection.php";

if(isset($_GET["id"])){

    $cart_id = $_GET["id"];

    Database::iud("DELETE FROM `cart` WHERE `id`='".$cart_id."'");
    echo ("Removed");

}else{
    echo ("Something went wrong.");
}

?>