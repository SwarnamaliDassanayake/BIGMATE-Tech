<?php
include "connection.php";
//get data within post method
$firstname = $_POST["firstname"];
$lastname = $_POST["lastname"];
$email = $_POST["email"];
$password = $_POST["password"];
$mobile = $_POST["mobile"];
$country = $_POST["country"];
//verifications
if (empty($firstname)) {
    echo ("Please Enter Your First Name.");
} else if (strlen($firstname) > 50) {
    echo ("First Name Must Contain LOWER THAN 50 characters.");
} else if (empty($lastname)) {
    echo ("Please Enter Your Last Name.");
} else if (strlen($lastname) > 50) {
    echo ("Last Name Must Contain LOWER THAN 50 characters.");
} else if (empty($email)) {
    echo ("Please Enter Your Email Address.");
} else if (strlen($email) > 100) {
    echo ("Email Address Must Contain LOWER THAN 100 characters.");
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalid Email Address.");
} else if (empty($password)) {
    echo ("Please Enter Your Password.");
} else if (strlen($password) < 5 || strlen($password) > 20) {
    echo ("Password Must Contain 5 to 20 Characters.");
} else if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{5,20}$/', $password)) {
    echo "Password must contain Letters, Numbers, and at least One Symbol.";
} else if (empty($mobile)) {
    echo ("Please Enter Your Mobile Number.");
} else if (strlen($mobile) != 10) {
    echo ("Mobile Number Must Contain 10 characters.");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $mobile)) {
    echo ("Invalid Mobile Number.");
} else if ($country == "0") {
    echo "Please Select Your Country.";
} else {
    //search data in database
    $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "'");
    $n = $rs->num_rows;
    if ($n > 0) {
        //search user details
        echo ("User with the same Email Address already exists.");
    } else {
        //register an new user
        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $d->setTimezone($tz);
        $date = $d->format("Y-m-d H:i:s");

        Database::iud("INSERT INTO `user`
        (`first_name`,`last_name`,`email`,`password`,`mobile`,`joined_date`,`gender_id`,`status_id`) VALUES 
        ('" . $firstname . "','" . $lastname . "','" . $email . "','" . $password . "','" . $mobile . "','" . $date . "','1','1')");

        $email = Database::$connection->insert_id;

        if ($n > 0) {
            Database::iud("INSERT INTO `address`(`user_email`,`country_id`) VALUES ('" . $email. "','" . $country . "')");

        }
        echo ("success");
    }
}
?>