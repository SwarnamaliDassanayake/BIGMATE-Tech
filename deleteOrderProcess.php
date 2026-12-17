<?php
include "connection.php";

if (isset($_GET["id"])) {
    $productId = $_GET["id"];

    Database::iud( "DELETE FROM `order` WHERE `id` = '".$productId."'");
    echo ("Removed");

} else {
       echo ("Something went wrong.");
}


?>
