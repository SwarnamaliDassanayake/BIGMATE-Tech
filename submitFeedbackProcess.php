<?php
session_start();
include "connection.php";

if (isset($_GET["id"])) {
    $product_id = $_GET["id"];
    $user = $_SESSION["user_email"];

    if (isset($_POST["feedtype"]) && isset($_POST["feed"]) && isset($_POST["user"])) {
        $feedtype = $_POST["feedtype"];
        $feed = $_POST["feed"];
        $user = $_POST["user"];

        // Set and get current date
        $datetime = new DateTime();
        $timezone = new DateTimeZone("Asia/Colombo");
        $datetime->setTimezone($timezone);
        $date = $datetime->format("Y-m-d");

        Database::iud("INSERT INTO `feedback`(`feedback`, `user_email`, `product_id`, `type_id`, `date`) VALUES ('" . $feed . "', '" . $user . "', '" . $product_id . "', '" . $feedtype . "', '" . $date . "')");
        echo ("Feedback sent.");
    } else {
        echo ("Please provide all required data.");
    }
} else {
    echo ("Something went wrong.");
}
?>
