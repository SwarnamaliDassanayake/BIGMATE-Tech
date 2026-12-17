<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product | Bigmate</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/bigmateIcon.png" />

</head>

<body class="bg-dark">

    <div class="container-fluid">
        <div class="row gy-3">

            <?php
            session_start();
            include "connection.php";
            if (isset($_SESSION["user"]["email"])) {

                if (isset($_SESSION["product"])) {
                    $product = $_SESSION["product"];


                    //product date
                    $product_rs = Database::search("SELECT product.id, product.price, product.description,
                    product.title, product.released_date, product.version, 
                    product.user_email, product.service_charge, 
                    product.country_in, product.country_out, product.srs, 
                    product.projectdoc, product.category_id, 
                    category.name AS categoryname 
                    FROM product 
                    INNER JOIN category ON product.category_id = category.id 
                    WHERE product.id ='" . $product["id"] . "'");

                    $product_num = $product_rs->num_rows;
                    if ($product_num == 1) {

                        $product_details = $product_rs->fetch_assoc();

                        //colour data
                        $productcolour_rs = Database::search("SELECT  product_has_colour.product_id, product_has_colour.colour_id, product_has_colour.secondary, product_has_colour.theme_id, product_has_colour.extra,
                        colour.colour AS colour_name, theme.name AS theme_name         
                        FROM product_has_colour
                        INNER JOIN colour ON product_has_colour.colour_id = colour.id
                        INNER JOIN theme ON product_has_colour.theme_id = theme.id 
                        WHERE product_has_colour.product_id = '" . $product["id"] . "'");

                        $productcolour_data = $productcolour_rs->fetch_assoc();

                        ?>


                        <!-- header -->
                        <div class="col-12 text-start text-md-center" style="background-color:#010152;">
                            <label class="form-label text-light fw-bold fs-1 col-10 col-md-11 ">Update Product</label>
                            <a class="col-2 col-md-1 col-md-3 ms-5 ms-md-0 mt-1" href="developerHome.php"><i
                                    class="bi bi-speedometer2 h1"></i></a>
                        </div>
                        <!-- header -->

                        <div class="col-12">
                            <div class="row">

                                <div class="col-12">
                                    <div class="row">

                                        <div class="col-6 col-lg-3 border-end border-success mt-3">
                                            <div class="row">

                                                <div class="col-12">
                                                    <label class="form-label fw-bold" style="font-size: 20px;">Developed by</label>
                                                </div>

                                                <div class="col-12">

                                                    <input type="text" class="form-control  text-center" id="developer" readonly
                                                        value="<?php echo $product["user_email"]; ?>  " />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-6 col-lg-3 border-end border-success mt-3">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold " style="font-size: 20px;">Select Product
                                                        Category</label>
                                                </div>
                                                <div class="col-12">
                                                    <select class="form-select text-center" id="category" disabled>
                                                        <option class="text-dark"
                                                            value="<?php echo $product_details['category_id']; ?>">
                                                            <?php echo $product_details["categoryname"]; ?>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-6 col-lg-3 border-end border-success mt-3">
                                            <div class="row">

                                                <div class="col-12">
                                                    <label class="form-label fw-bold" style="font-size: 20px;">Product
                                                        Version</label>
                                                </div>

                                                <div class="col-12">
                                                    <input type="text" class="form-control  text-center"
                                                        value="<?php echo $product_details['version']; ?>" id="version" />
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-6 col-lg-3 mt-3">
                                            <div class="row">

                                                <div class="col-12">
                                                    <label class="form-label fw-bold " style="font-size: 20px;">Date of
                                                        Released</label>
                                                </div>

                                                <div class="col-12">
                                                    <input type="text" class="form-control  text-center" readonly id="released"
                                                        value="<?php echo $product_details['released_date']; ?>" />

                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr class="border-success" />
                                        </div>

                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold" style="font-size: 20px;">
                                                        Add a Tittle to your Product
                                                    </label>
                                                </div>
                                                <div class="offset-0 offset-lg-2 col-12 col-lg-8">
                                                    <input type="text " class="form-control  text-center" id="title"
                                                        value="<?php echo $product_details['title']; ?>" readonly disabled  />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr class="border-success" />
                                        </div>

                                        <div class="col-12">
                                            <div class="row">

                                                <div class="col-12">
                                                    <div class="row">

                                                        <div class="col-12">
                                                            <label class="form-label fw-bold" style="font-size: 20px;">Set Colour
                                                                Code</label>
                                                        </div>

                                                        <div class="col-12 ">
                                                            <div class="row">

                                                                <div class="col-6 col-lg-3 mt-2">
                                                                    <select class="col-12 form-select" id="theme">
                                                                        <option class="text-dark  text-center"
                                                                            value="<?php echo $productcolour_data["theme_id"]; ?>">
                                                                            <?php echo $productcolour_data["theme_name"]; ?>
                                                                            <?php
                                                                            $theme_rs = Database::search("SELECT * FROM `theme`");
                                                                            $theme_num = $theme_rs->num_rows;

                                                                            for ($x = 0; $x < $theme_num; $x++) {
                                                                                $theme_data = $theme_rs->fetch_assoc();
                                                                                ?>
                                                                            <option class="text-dark  text-center"
                                                                                value="<?php echo $theme_data["id"]; ?>">
                                                                                <?php echo $theme_data["name"]; ?>
                                                                            </option>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                    </select>
                                                                </div>

                                                                <div class="col-6 col-lg-3 mt-2">
                                                                    <select class="col-12 form-select" id="colour">
                                                                        <option class="text-dark  text-center"
                                                                            value="<?php echo $productcolour_data["colour_id"]; ?>">
                                                                            <?php echo $productcolour_data["colour_name"]; ?>
                                                                        </option>

                                                                        <?php
                                                                        $colour_rs = Database::search("SELECT * FROM `colour`");
                                                                        $colour_num = $colour_rs->num_rows;

                                                                        for ($x = 0; $x < $colour_num; $x++) {
                                                                            $colour_data = $colour_rs->fetch_assoc();

                                                                            ?>
                                                                            <option class="text-dark  text-center"
                                                                                value="<?php echo $colour_data["id"]; ?>">
                                                                                <?php echo $colour_data["colour"]; ?>
                                                                            </option>

                                                                        <?php } ?>
                                                                    </select>
                                                                </div>

                                                                <div class="col-6 col-lg-3 mt-2">
                                                                    <div class="input-group mb-2">
                                                                        <input type="text" class="form-control"
                                                                            placeholder="Add Secondary Color" id="secondary"
                                                                            value=" <?php echo $productcolour_data["secondary"]; ?>" />
                                                                        <button class="btn btn-outline-primary" type="button"
                                                                            id="secondBtn">
                                                                            <span id="secondText">+ Add</span>
                                                                            <input type="color" id="secondaryColorPicker"
                                                                                style="display: none; height: 17px; width: 35px;"
                                                                                value="<?php echo $productcolour_data["secondary"]; ?>" />
                                                                        </button>

                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-lg-3 mt-2">
                                                                    <div class="input-group mb-2">
                                                                        <input type="text" class="form-control"
                                                                            placeholder="Add Extra Color" id="extra"
                                                                            value=" <?php echo $productcolour_data["extra"]; ?>" />
                                                                        <button class="btn btn-outline-primary" type="button"
                                                                            id="extraBtn">
                                                                            <span id="extraText">+ Add</span>
                                                                            <input type="color" id="extraColorPicker"
                                                                                style="display: none; height: 17px; width: 35px;"
                                                                                value="<?php echo $productcolour_data["extra"]; ?>" />
                                                                        </button>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr class="border-success" />
                                        </div>

                                        <div class="col-12">
                                            <div class="row">

                                                <div class="col-6 border-end border-success">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label class="form-label fw-bold" style="font-size: 20px;">Price</label>
                                                        </div>
                                                        
                                                        <div class="col-12 col-lg-12">
                                                            <div class="row">
                                                                <div class="col-12 offset-lg-1 col-lg-3">
                                                                    <label class="form-label">Estimated Price</label>
                                                                </div>
                                                                <div class="col-12 col-lg-8 ">
                                                                    <div class="input-group mb-2 mt-2">
                                                                        <span class="input-group-text">$</span>
                                                                        <input type="text" class="form-control" disabled
                                                                            value="<?php echo $product_details['price']; ?>" />
                                                                        <span class="input-group-text">.00</span>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 offset-lg-1 col-lg-3">
                                                                    <label class="form-label">Additional Service Charge</label>
                                                                </div>
                                                                <div class="col-12 col-lg-8 ">
                                                                    <div class="input-group mb-2 mt-2">
                                                                        <span class="input-group-text">$</span>
                                                                        <input type="text" class="form-control" id="service"
                                                                            value="<?php echo $product_details['service_charge']; ?>" />
                                                                        <span class="input-group-text">.00</span>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="row">

                                                        <div class="col-12">
                                                            <label class="form-label fw-bold" style="font-size: 20px;">Approved
                                                                Payment Methods</label>
                                                        </div>

                                                        <div class="col-12">
                                                            <div class="row gap-3">
                                                                <div class="offset-0 offset-lg-2 col-3 payment">
                                                                    <img src="resources/payment_method/card_payment.png">
                                                                </div>
                                                                <div class="col-3 payment">
                                                                    <img src="resources/payment_method/google_payment.png">
                                                                </div>
                                                                <div class="col-3 payment">
                                                                    <img src="resources/payment_method/bank_payment.png">
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr class="border-success" />
                                        </div>

                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold" style="font-size: 20px;">Delivery Cost with
                                                        Pen Driver or CD</label>
                                                </div>
                                                <div class="col-12 col-lg-6 border-end border-success">
                                                    <div class="row">
                                                        <div class="col-12 offset-lg-1 col-lg-3">
                                                            <label class="form-label">Domestic delivery cost</label>
                                                        </div>
                                                        <div class="col-12 col-lg-8">
                                                            <div class="input-group mb-2 mt-2">
                                                                <span class="input-group-text">$.</span>
                                                                <input type="text" class="form-control" id="domestic"
                                                                    value="<?php echo $product_details['country_in']; ?>" />
                                                                <span class="input-group-text">.00</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <div class="row">
                                                        <div class="col-12 offset-lg-1 col-lg-3">
                                                            <label class="form-label">Out of country delivery cost</label>
                                                        </div>
                                                        <div class="col-12 col-lg-8">
                                                            <div class="input-group mb-2 mt-2">
                                                                <span class="input-group-text">$</span>
                                                                <input type="text" class="form-control" id="world"
                                                                    value="<?php echo $product_details['country_out']; ?>" />
                                                                <span class="input-group-text">.00</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr class="border-success" />
                                        </div>

                                        <div class="col-12 col-lg-6">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold" style="font-size: 20px;">SRS Document</label>
                                                </div>

                                                <div class="col-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="Enter google drive link to the SRS document." id="srsdoc"
                                                        value="<?php echo $product_details['srs']; ?>" />
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-12 col-lg-6">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold" style="font-size: 20px;">Project
                                                        Document</label>
                                                </div>

                                                <div class="col-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="Enter google drive link to the Project document."
                                                        id="projectdoc" value="<?php echo $product_details['projectdoc']; ?>" />
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold" style="font-size: 20px;">Product
                                                        Description</label>
                                                </div>
                                                <div class="col-12">
                                                    <textarea cols="30" rows="15" class="form-control" id="description"
                                                        placeholder="Write the features and additional details of the product. (Maximum 600 characters.)"><?php echo $product_details['description']; ?></textarea>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr class="border-success" />
                                        </div>

                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold" style="font-size: 20px;">Add Product
                                                        Images</label>
                                                </div>
                                                <div class="offset-lg-3 offset-1 col-10 col-lg-6 ">

                                                    <?php

                                                    $img = array();

                                                    $img[0] = "resources/addproductimg.svg";
                                                    $img[1] = "resources/addproductimg.svg";
                                                    $img[2] = "resources/addproductimg.svg";
                                                    $img[3] = "resources/addproductimg.svg";

                                                    $product_img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $product["id"] . "'");
                                                    $product_img_num = $product_img_rs->num_rows;

                                                    for ($x = 0; $x < $product_img_num; $x++) {
                                                        $product_img_data = $product_img_rs->fetch_assoc();

                                                        $img[$x] = $product_img_data["path"];
                                                    }

                                                    ?>
                                                    <div class="row">
                                                        <div class="col-3 border border-primary rounded" style="cursor: pointer;">
                                                            <img s src="<?php echo $img[0]; ?>" class="img-fluid"
                                                                style="width: 250px;" id="i0" />
                                                        </div>
                                                        <div class="col-3 border border-primary rounded" style="cursor: pointer;">
                                                            <img src="<?php echo $img[1]; ?>" class="img-fluid"
                                                                style="width: 250px;" id="i1" />
                                                        </div>
                                                        <div class="col-3 border border-primary rounded" style="cursor: pointer;">
                                                            <img src="<?php echo $img[2]; ?>" class="img-fluid"
                                                                style="width: 250px;" id="i2" />
                                                        </div>
                                                        <div class="col-3 border border-primary rounded" style="cursor: pointer;">
                                                            <img src="<?php echo $img[3]; ?>" class="img-fluid"
                                                                style="width: 250px;" id="i3" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="offset-lg-3 col-12 col-lg-6 d-grid mt-3">
                                                    <input type="file" class="d-none" multiple id="imageuploader" />
                                                    <label for="imageuploader" class="col-12 btn btn-primary"
                                                        onclick="changeProductImage();">Change Images</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr class="border-success" />
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Notice...</label><br />
                                            <label class="form-label">
                                                We are taking 5% of the product from price from every
                                                product as a service charge.
                                            </label>
                                        </div>

                                        <div class="offset-lg-4 col-12 col-lg-4 d-grid mt-3 mb-3">
                                            <button class="btn btn-success" value="<?php echo $product['id']; ?>);"
                                                onclick="updateProduct(<?php echo $product['id']; ?>);">Save Product</button>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>

                        <?php
                    } else {
                        echo ("Sorry for the inconvenience.Please try again later.");
                    }
                } else {
                    ?>
                    <script>
                        alert("Please select a product to update.");
                        window.location = "myProducts.php";
                    </script>
                    <?php
                }
            } else {
                ?>

                <?php
            }

            include "footer.php";
            ?>
        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const secondaryInput = document.getElementById('secondary');
            const extraInput = document.getElementById('extra');
            const secondBtn = document.getElementById('secondBtn');
            const extraBtn = document.getElementById('extraBtn');
            const secondaryColorPicker = document.getElementById('secondaryColorPicker');
            const extraColorPicker = document.getElementById('extraColorPicker');

            secondBtn.addEventListener('click', function () {
                if (secondaryColorPicker.style.display === 'none') {
                    secondaryColorPicker.style.display = 'inline';
                    secondText.textContent = '';
                } else {
                    secondaryColorPicker.style.display = 'none';
                    secondText.textContent = '+ Add';
                }
            });

            extraBtn.addEventListener('click', function () {
                if (extraColorPicker.style.display === 'none') {
                    extraColorPicker.style.display = 'inline';
                    extraText.textContent = '';
                } else {
                    extraColorPicker.style.display = 'none';
                    extraText.textContent = '+ Add';
                }
            });

            secondaryColorPicker.addEventListener('change', function () {
                secondaryInput.value = secondaryColorPicker.value;
                secondaryColorPicker.style.display = 'none';
                secondText.textContent = '+ Add';
            });

            extraColorPicker.addEventListener('change', function () {
                extraInput.value = extraColorPicker.value;
                extraColorPicker.style.display = 'none';
                extraText.textContent = '+ Add';
            });
        });
    </script>
</body>

</html>