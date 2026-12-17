<?php

include "connection.php";

$email2 = $_POST["email2"];
$newpassword = $_POST["newpassword"];
$retypepassword = $_POST["retypepassword"];
$verificationcode= $_POST["verificationcode"];



    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email2."' AND `verification_code`='".$verificationcode."'");
    $num = $rs->num_rows;

    if($num == 1){

        Database::iud("UPDATE `user` SET `password`='".$retypepassword."' WHERE `email`='".$email2."'");
        echo ("success");

    }else{
        echo ("Invalid Email Address or verificationcode Code");
    }


?>