<?php
session_start();
include "connection.php";

if (isset($_GET["product"])) {
    $product = $_GET["product"];

    // Ensure POST variables are set
    if (isset($_POST["version"], $_POST["theme"], $_POST["colour"], $_POST["secondary"], $_POST["extra"], $_POST["service"], $_POST["domestic"], $_POST["world"], $_POST["srsdoc"], $_POST["projectdoc"], $_POST["description"])) {
        $version = $_POST["version"];
        $theme = $_POST["theme"];
        $colour = $_POST["colour"];
        $secondary = $_POST["secondary"];
        $extra = $_POST["extra"];
        $service = $_POST["service"];
        $domestic = $_POST["domestic"];
        $world = $_POST["world"];
        $srsdoc = $_POST["srsdoc"];
        $projectdoc = $_POST["projectdoc"];
        $description = $_POST["description"];

        // Check if the product with the specified ID exists
        $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $product . "'");
        $product_num = $product_rs->num_rows;

        if ($product_num > 0) {

            // Retrieve product data
            $product_data = $product_rs->fetch_assoc();
            $product_id = $product_data["id"];
            $img_name = $product_data["title"];
            $img_version = $product_data["version"];

            // Update product details
            Database::iud("UPDATE `product` SET `description`='$description', `version`='$version', `service_charge`='$service', `country_in`='$domestic', `country_out`='$world', `srs`='$srsdoc', `projectdoc`='$projectdoc' WHERE `id`='$product_id'");

            // Update product color and theme
            Database::iud("UPDATE `product_has_colour` SET `colour_id`='$colour', `secondary`='$secondary', `theme_id`='$theme', `extra`='$extra' WHERE `product_id`='$product_id'");

            // Handle image uploads
            $length = count($_FILES);

            if ($length <= 4 && $length > 0) {
                $allowed_image_extensions = array("image/jpeg", "image/png", "image/svg+xml");

                // Check current images in the database
                $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='$product_id'");
                $img_num = $img_rs->num_rows;

                // Delete existing images from database and "C:\xampp\htdocs\bigmate\resources\product_images" folder 
                if ($img_num > 0) {
                    while ($img_data = $img_rs->fetch_assoc()) {
                        $img_path = $img_data["path"];
                        if (file_exists($img_path)) {
                            unlink($img_path); 
                        }
                    }
                    Database::iud("DELETE FROM `product_img` WHERE `product_id`='$product_id'");
                }

                for ($x = 0; $x < $length; $x++) {
                    if (isset($_FILES["image" . $x])) {
                        $image_file = $_FILES["image" . $x];
                        $file_extension = $image_file["type"];

                        if (in_array($file_extension, $allowed_image_extensions)) {
                            $new_img_extension = "";

                            switch ($file_extension) {
                                case "image/jpeg":
                                    $new_img_extension = ".jpeg";
                                    break;
                                case "image/png":
                                    $new_img_extension = ".png";
                                    break;
                                case "image/svg+xml":
                                    $new_img_extension = ".svg";
                                    break;
                            }

                            $file_number = $x;
                            $file_name = "resources/product_images/" . $img_name . "_" . $img_version . "(" . $file_number . ")" . $new_img_extension;

                            // Move uploaded file and insert into database
                            move_uploaded_file($image_file["tmp_name"], $file_name);
                            Database::iud("INSERT INTO `product_img` (`product_id`, `path`) VALUES ('$product_id', '$file_name')");
                        } else {
                            echo "Invalid image type.";
                            exit;
                        }
                    }
                }
            } else {
                echo ('Invalid Image Count.');
            }

            echo ('Product has been Updated.');
        } else {
            echo ('Product does not exist.');
        }
    } else {
        echo ('Missing required fields.');
    }
} else {
    echo ('Product ID is not set.');
}
?>
