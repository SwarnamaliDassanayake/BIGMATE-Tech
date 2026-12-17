<?php

session_start();
include "connection.php";

$email = $_SESSION["user"]["email"];

$category = $_POST["category"];
$version = $_POST["version"];
$title = $_POST["title"];
$theme = $_POST["theme"];
$colour = $_POST["colour"];
$secondary = $_POST["secondary"];
$extra = $_POST["extra"];
$price = $_POST["price"];
$service = $_POST["service"];
$domestic = $_POST["domestic"];
$world = $_POST["world"];
$srsdoc = $_POST["srsdoc"];
$projectdoc = $_POST["projectdoc"];
$description = $_POST["description"];

// Check if the product with the same title and version already exists
$product_rs = Database::search("SELECT * FROM `product` WHERE `user_email`='" . $email . "' AND `title`='" . $title . "' AND `version`='" . $version . "' AND `category_id`='" . $category . "'");
$product_num = $product_rs->num_rows;

if ($product_num > 0) {
    echo "The product Title and Version already exist under the selected category.";
} else {
    // Fetch user details
    $details_rs = Database::search("SELECT * FROM `developer` WHERE `user_email`='" . $email . "'");
    if ($details_rs->num_rows > 0) {
        $user_details = $details_rs->fetch_assoc();
        $user = $user_details["user_email"];

        // Set and get current date
        $datetime = new DateTime();
        $timezone = new DateTimeZone("Asia/Colombo");
        $datetime->setTimezone($timezone);
        $date = $datetime->format("Y-m-d");

        Database::iud("INSERT INTO `product` 
        (`user_email`, `category_id`, `version`, `title`, `price`, `released_date`, `service_charge`, `country_in`, `country_out`,`srs`,`projectdoc`, `description`) VALUES 
        ('$user', '$category', '$version', '$title', '$price', '$date', '$service', '$domestic', '$world', '$srsdoc', '$projectdoc', '$description')");

        $product_id = Database::$connection->insert_id;


        // Insert colours
        if ($extra == "") {
            Database::search("INSERT INTO `product_has_colour`(`product_id`, `colour_id`, `theme_id`, `secondary`) VALUES 
                    ('$product_id', '$colour', '$theme', '$secondary')");
        } else {
            Database::search("INSERT INTO `product_has_colour`(`product_id`, `colour_id`, `theme_id`, `secondary`, `extra`) VALUES 
                    ('$product_id', '$colour', '$theme', '$secondary', '$extra')");
        }


        // Insert images
        $length = sizeof($_FILES);

        if ($length <= 4 && $length > 0) {

            $allowed_image_extensions = array("image/jpeg", "image/png", "image/svg+xml");

            for ($x = 0; $x < $length; $x++) {
                if (isset($_FILES["image" . $x])) {

                    $image_file = $_FILES["image" . $x];
                    $file_extension = $image_file["type"];

                    if (in_array($file_extension, $allowed_image_extensions)) {

                        $new_img_extension;

                        if ($file_extension == "image/jpeg") {
                            $new_img_extension = ".jpeg";
                        } else if ($file_extension == "image/png") {
                            $new_img_extension = ".png";
                        } else if ($file_extension == "image/svg+xml") {
                            $new_img_extension = ".svg";
                        } else if ($file_extension == "image/svg+xml") {
                            $new_img_extension = ".svg";
                        }


                        $file_number = $x; // Adjust the numbering starting from 0
                        $file_name = "resources//product_images//" . $title . "_" . $version . "(" . $file_number . ")" . $new_img_extension;
                        move_uploaded_file($image_file["tmp_name"], $file_name);



                        Database::iud("INSERT INTO `product_img`(`path`,`product_id`) VALUES 
                    ('" . $file_name . "','" . $product_id . "')");

                    } else {
                        echo ("Inavid image type.");
                    }

                } else {
                    echo ("Invalid Image Count.");
                }
            }



        }

        echo ('New product added.');
    }
}

?>