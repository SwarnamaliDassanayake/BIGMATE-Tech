<?php
session_start();
include "connection.php";
if (isset($_SESSION["user"])) {
    if (isset($_GET["id"])) {
        $product_id = $_GET["id"];
        $user = $_SESSION["user"]["email"];
        // Check if the product is already in the watchlist
        $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `user_email`='" . $user . "' AND `product_id`='" . $product_id . "'");
        $watchlist_num = $watchlist_rs->num_rows;
        if ($watchlist_num == 1) {
            echo ("Already added");
        } else {
            // Insert the product into the watchlist
            Database::iud("INSERT INTO `watchlist`(`user_email`,`product_id`) VALUES ('" . $user . "','" . $product_id . "')");
            echo ("New product added to the watchlist.");
        }
    } else {
        echo ("Something went wrong.");
    }
} else {
    echo ("Please login or signup first.");
}
?>
