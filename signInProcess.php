<?php
session_start();
include "connection.php";
//get data within post method
$email = $_POST["email"];
$password = $_POST["password"];
$rememberme = $_POST["rememberme"];
//verifications
if(empty($email)){
    echo ("Please Enter Your Email Adderess.");
}else if (empty($password)){
    echo ("Please Enter Your Password.");
}else{
 $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."' AND `password`='".$password."'");
 $n = $rs->num_rows;
 if($n == 1){
    echo ("Success");
    $d = $rs->fetch_assoc();
    $_SESSION["user"] = $d;
    if($rememberme == "true"){
        setcookie("email",$email,time()+(60*60*24*365));
        setcookie("password",$password,time()+(60*60*24*365));
    }else{
        setcookie("email","",-1);
        setcookie("password","",-1);
    }
 }else{
    echo ("Invalid Username or Password.");
 }
}
?>