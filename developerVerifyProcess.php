<?php
session_start();
include "connection.php";

if(isset($_POST["verification"])){

    $verification = $_POST["verification"];

    $admin_rs = Database::search("SELECT * FROM `developer` WHERE `verification_code`='".$verification."'");
    $admin_num = $admin_rs->num_rows;

    if($admin_num == 1){

        $admin_data = $admin_rs->fetch_assoc();
        $_SESSION["admin"] = $admin_data;
        echo ("success");

    }else{
        echo ("Invalid Verification Code.");
    }

}else{
    echo ("Please enter the verification code.");
}
?>