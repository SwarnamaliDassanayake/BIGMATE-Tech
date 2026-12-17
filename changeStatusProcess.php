<?php
include "connection.php";

$invoice_id = $_GET["id"];

$invoice_rs = Database::search("SELECT * FROM `invoice` WHERE `id`='".$invoice_id."'");
$invoice_num = $invoice_rs->num_rows;

if($invoice_num == 1){

    $product_data = $invoice_rs->fetch_assoc();
    $status = $product_data["invoice_status_id"];

    if($status == 0){
        Database::iud("UPDATE `invoice` SET `invoice_status_id` = '1' WHERE `id`='".$invoice_id."'");
        echo ("conformed");
    }else if($status == 1){
        Database::iud("UPDATE `invoice` SET `invoice_status_id`='2' WHERE `id`='".$invoice_id."'");
        echo ("packed");
    } else if($status == 2){
        Database::iud("UPDATE `invoice` SET `invoice_status_id`='3' WHERE `id`='".$invoice_id."'");
        echo ("Outed");
    }

}else{
    echo ("Something went wrong. Please try again later.");
}

?>