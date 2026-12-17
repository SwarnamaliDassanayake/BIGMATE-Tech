<?php
include "connection.php";

if(isset($_GET["id"])){
    $product = $_GET["id"];

    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='".$product."'");
    $product_num = $product_rs->num_rows;

    if($product_num == 1){
        $product_data = $product_rs->fetch_assoc();
            
            Database::iud("DELETE FROM  `product_img`  WHERE `product_id`='".$product."'");
            Database::iud("DELETE FROM  `product_has_colour`  WHERE `product_id`='".$product."'");
            Database::iud("DELETE FROM  `cart`  WHERE `product_id`='".$product."'");
            Database::iud("DELETE FROM  `watchlist`  WHERE `product_id`='".$product."'");
            Database::iud("DELETE FROM  `order`  WHERE `product_id`='".$product."'");
            Database::iud("DELETE FROM  `feedback`  WHERE `product_id`='".$product."'");
            Database::iud("DELETE FROM  `product`  WHERE `id`='".$product."'");
            echo ($product_data["title"]." has been deleted.");
        
    }else{
        echo ("Cannot find the product. Please try again later.");
    }
}else{
    echo ("Something went wrong.");
}
?>