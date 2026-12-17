<?php
session_start();
include "connection.php";
$email = $_SESSION["user"]["email"];
$firstname = $_POST["firstname"];
$lastname = $_POST["lastname"];
$nic = $_POST["nic"];
$mobile = $_POST["mobile"];
$no = $_POST["no"];
$line1 = $_POST["line1"];
$line2 = $_POST["line2"];
$gender = $_POST["gender"];
$country = $_POST["country"];
$postalcode = $_POST["postalcode"];
$user_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "'");
if ($user_rs->num_rows == 1) {
    Database::iud("UPDATE `user` SET 
    `first_name`='" . $firstname . "',
    `last_name`='" . $lastname . "',
    `nic`='" . $nic . "',
    `mobile`='" . $mobile . "' ,
    `gender_id`='" . $gender . "' 
    WHERE `email`='" . $email . "'");
    $address_rs = Database::search("SELECT * FROM `address`  WHERE `user_email`='" . $email . "'");
    if ($address_rs->num_rows == 1) {
        Database::iud("UPDATE `address` SET 
        `country_id`='" . $country . "',
        `no`='" . $no . "', 
        `line1`='" . $line1 . "',
        `line2`='" . $line2 . "',
        `postalcode`='" . $postalcode . "' 
        WHERE `user_email`='" . $email . "'");
    } else {
        Database::iud("INSERT INTO `address`(`user_email`,`country_id`,`no`,`line1`,`line2`,`postalcode`) 
        VALUES ('" . $email . "','" . $country . "','" . $no . "','" . $line1 . "','" . $line2 . "','" . $postalcode . "')");
    }
    if (sizeof($_FILES) == 1) {
        $image = $_FILES["i"];
        $image_extension = $image["type"];
        $allowed_image_extensions = array("image/jpeg", "image/png", "image/svg+xml");
        if (in_array($image_extension, $allowed_image_extensions)) {
            $new_img_extension;
            if ($image_extension == "image/jpeg") {
                $new_img_extension = ".jpeg";
            } else if ($image_extension == "image/png") {
                $new_img_extension = ".png";
            } else if ($image_extension == "image/svg+xml") {
                $new_img_extension = ".svg";
            }
            $file_name = "resources//profile_images//" . $email . $new_img_extension;
            move_uploaded_file($image["tmp_name"], $file_name); //image save with the user's mail
            $profile_img_rs = Database::search("SELECT * FROM `profile_img` WHERE `user_email`='" . $email . "'");
            if ($profile_img_rs->num_rows == 1) {
                Database::iud("UPDATE `profile_img` SET `path`='" . $file_name . "' WHERE `user_email`='" . $email . "'");
                echo ("Updated");
            } else {
                Database::iud("INSERT INTO `profile_img`(`path`,`user_email`) VALUES ('" . $file_name . "','" . $email . "')");
                echo ("Saved");
            }
        }
    } else if (sizeof($_FILES) == 0) {
        // No new image provided, use the existing image path for the update
        $existing_profile_img_rs = Database::search("SELECT * FROM `profile_img` WHERE `user_email`='" . $email . "'");
        if ($existing_profile_img_rs->num_rows == 1) {
            $existing_profile_img = $existing_profile_img_rs->fetch_assoc();
            $file_name = $existing_profile_img['path'];
            Database::iud("UPDATE `profile_img` SET `path`='" . $file_name . "' WHERE `user_email`='" . $email . "'");
            echo ("Update Successful");
        } else {
            echo ("No existing image found for the user.");
        }
    } else {
        echo ("Invalid user.");
    }
}
?>