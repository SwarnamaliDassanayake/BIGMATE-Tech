<?php
include "connection.php";
if(isset($_GET["id"])){
    $watchlist_id = $_GET["id"];
    Database::iud("DELETE FROM `Watchlist` WHERE `id`='".$watchlist_id."'");
    echo ("Removed");
}else{
    echo ("Something went wrong.");
}
?>