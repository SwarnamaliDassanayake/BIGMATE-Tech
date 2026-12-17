<?php

include "connection.php";

if (isset($_GET["servicerequest"]) && isset($_GET["id"])) {
    
    $servicerequest = $_GET["servicerequest"];
    $cart_id = $_GET["id"];

    Database::iud("UPDATE `cart` SET `request`='" . $servicerequest . "' WHERE `id`='" . $cart_id . "'");
    echo "Updated";
} else {
    echo "Failed to update";
}

?>
