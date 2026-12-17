<?php
session_start();
include "connection.php";

if (isset($_SESSION["user"])) {
    $product = $_GET["product"];
    $quantity = $_GET["quantity"];
    $service = $_GET["service"];
    $user = $_SESSION["user"]["email"];

    $paymentData = [];

    $orderId = uniqid();

    // Fetch product data
    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='$product'");
    if ($product_rs->num_rows == 0) {
        echo "Product not found";
        exit;
    }
    $product_data = $product_rs->fetch_assoc();

    // Fetch developer data
    $developer_rs = Database::search("SELECT * FROM `product` INNER JOIN user ON product.user_email=user.email WHERE `id`='$product'");
    if ($developer_rs->num_rows == 0) {
        echo "Developer not found";
        exit;
    }
    $developer_data = $developer_rs->fetch_assoc();
    $developer_id = $developer_data["user_email"];

    // Fetch developer address data
    $developeraddress_rs = Database::search("SELECT * FROM `address` INNER JOIN country ON address.country_id=country.id WHERE `user_email`='$developer_id'");
    if ($developeraddress_rs->num_rows == 0) {
        echo "Developer address not found";
        exit;
    }
    $developeraddress_data = $developeraddress_rs->fetch_assoc();
    $developercountry_id = $developeraddress_data["country_id"];

    // Fetch user address data
    $address_rs = Database::search("SELECT * FROM `address` INNER JOIN country ON address.country_id=country.id WHERE `user_email`='$user'");
    $address_num = $address_rs->num_rows;

    if ($address_num == 1) {
        $country_data = $address_rs->fetch_assoc();
        $country_id = $country_data["country_id"];

        $delivery = ($country_id == $developercountry_id) ? $product_data["country_in"] : $product_data["country_out"];
        $amount = ((int) $product_data["price"] * (int) $quantity) + (int) $delivery;

        $fname = $_SESSION["user"]["first_name"];
        $lname = $_SESSION["user"]["last_name"];
        $mobile = $_SESSION["user"]["mobile"];
        $uaddress = $country_data["address"];
        $country = $country_data["name"];
        $currency = "LKR";

        $merchant_secret = "MjM3NTIxMTQ2NzM3MTM0MjYzMzIzNDc5OTg4MjU1NDk2Mzk2MDQ2";
        $merchant_id = "1227383";

        $hash = strtoupper(
            md5(
                $merchant_id .
                $order_id .
                number_format($amount, 2, '.', '') .
                $currency .
                strtoupper(md5($merchant_secret))
            )
        );

        $array = [];
        $array["id"] = $order_id;
        $array["item"] = $product_data["name"]; // Assuming you want the product name here           
        $array["amount"] = $amount;
        $array["first_name"] = $fname;
        $array["last_name"] = $lname;
        $array["mobile"] = $mobile;
        $array["address"] = $uaddress;
        $array["city"] = $country;
        $array["mail"] = $user; // Assuming user email is the mail           
        $array["hash"] = $hash;

        echo json_encode($array);
    } else {
        echo "2"; // User address not found
    }
} else {
    echo "1"; // User session not found
}
?>