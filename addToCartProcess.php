<?php
session_start();
include "connection.php";
if (isset($_SESSION["user"])) {
    if (isset($_GET["id"])) {
        $product_id = $_GET["id"];
        $user = $_SESSION["user"]["email"];
        $cart_rs = Database::search("SELECT * FROM `cart` WHERE `product_id`='" . $product_id . "' AND `user_email`='" . $user . "'");
        $cart_num = $cart_rs->num_rows;
        $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $product_id . "'");
        $product_data = $product_rs->fetch_assoc();
        if ($cart_num == 1) {
            $cart_data = $cart_rs->fetch_assoc();
            $current_quantity = $cart_data["quantity"];
            $new_quantity = (int) $current_quantity + 1;
            Database::iud("UPDATE `cart` SET `quantity`='" . $new_quantity . "' WHERE `id`='" . $cart_data["id"] . "'");
            echo ("Cart updated");
        } else {
            Database::iud("INSERT INTO `cart`(`quantity`,`user_email`,`product_id`) VALUES ('1','" . $user . "','" . $product_id . "')");
            echo ("New product added to the cart.");
        }
    } else {
        echo ("Someting Went Wrong.");
    }
} else {
    echo ("Please Login or Signup first.");
}
?>