<?php

session_start();
include "connection.php";

if (isset($_SESSION["user"])) {
    $email = $_SESSION["user"]["email"];

    $details_rs = Database::search("SELECT * FROM `developer` WHERE `user_email`='" . $email . "' ");
    $user_details = $details_rs->fetch_assoc();

    $datetime = new DateTime();
    $timezone = new DateTimeZone("Asia/Colombo");
    $datetime->setTimezone($timezone);
    $date = $datetime->format("Y-m-d H:i:s"); ?>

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

                <!-- header -->
                <div class="col-12 text-start text-md-center" style="background-color:#010152;">
                    <label class="form-label text-light fw-bold fs-1 col-10 col-md-11 ">Add Product</label>
                    <a class="col-2 col-md-1 col-md-3 ms-5 ms-md-0 mt-1" href="developerHome.php"><i
                            class="bi bi-speedometer2 h1"></i></a>
                </div>
                <!-- header -->

                <div class="col-12">
                    <div class="row">

                        <div class="col-12">
                            <div class="row">

                                <div class="col-6 col-md-3 border-end border-success mt-3">
                                    <div class="row">

                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Developed by</label>
                                        </div>

                                        <div class="col-12">

                                            <input type="text " class="form-control text-center" id="developer" readonly
                                                value="<?php echo $user_details["user_email"]; ?> " />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 border-end border-success mt-3">
                                    <div class="row">

                                        <div class="col-12">
                                            <label class="form-label fw-bold " style="font-size: 20px;">Select Product
                                                Category</label>
                                        </div>

                                        <div class="col-12">
                                            <select class="form-select text-center" id="category">
                                                <option class="text-dark text-center" value="0">Select Category</option>
                                                <?php
                                                $category_rs = Database::search("SELECT * FROM `category`");
                                                $category_num = $category_rs->num_rows;

                                                for ($x = 0; $x < $category_num; $x++) {
                                                    $category_data = $category_rs->fetch_assoc();
                                                    ?>
                                                    <option class="text-dark text-center"
                                                        value="<?php echo $category_data["id"]; ?>">
                                                        <?php echo $category_data["name"]; ?>
                                                    </option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 border-end border-success mt-3">
                                    <div class="row">

                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Product
                                                Version</label>
                                        </div>

                                        <div class="col-12">
                                            <input type="text" class="form-control text-center" placeholder="ex:- v_1.0.8"
                                                id="version" />
                                        </div>

                                    </div>
                                </div>

                                <div class="col-6 col-md-3 mt-3">
                                    <div class="row">

                                        <div class="col-12">
                                            <label class="form-label fw-bold " style="font-size: 20px;">Date of
                                                Released</label>
                                        </div>

                                        <div class="col-12">
                                            <input type="text" class="form-control text-center" readonly id="released"
                                                value="<?php echo $datetime->format('Y-m-d'); ?>" />

                                        </div>

                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr class="border-success" />
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold " style="font-size: 20px;">
                                                Add a Tittle to your Product
                                            </label>
                                        </div>
                                        <div class="offset-0 offset-md-2 col-12 col-md-8">
                                            <input type="text" class="form-control text-center" id="title" />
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

                                                        <div class="col-6 col-md-3 mt-2">
                                                            <select class="col-12 form-select" id="theme">
                                                                <option class="text-dark  text-center" value="0">Select
                                                                    Colour Theme
                                                                </option>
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

                                                        <div class="col-6 col-md-3 mt-2">
                                                            <select class="col-12 form-select" id="colour">
                                                                <option class="text-dark  text-center" value="0">Select Main
                                                                    Colour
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
                                                                    <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>


                                                        <div class="col-6 col-md-3 mt-2">
                                                            <div class="input-group mb-2">
                                                                <input type="text" class="form-control"
                                                                    placeholder="Add Secondary Color" id="secondary" />
                                                                <button class="btn btn-outline-primary" type="button"
                                                                    id="secondBtn">
                                                                    <span id="secondText">+ Add</span>
                                                                    <input type="color" id="secondaryColorPicker"
                                                                        style="display: none; height: 17px; width: 35px;" />
                                                                </button>
                                                            </div>
                                                        </div>

                                                        <div class="col-6 col-md-3 mt-2">
                                                            <div class="input-group mb-2">
                                                                <input type="text" class="form-control"
                                                                    placeholder="Add Extra Color" id="extra" />
                                                                <button class="btn btn-outline-primary" type="button"
                                                                    id="extraBtn">
                                                                    <span id="extraText">+ Add</span>
                                                                    <input type="color" id="extraColorPicker"
                                                                        style="display: none; height: 17px; width: 35px;" />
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
                                                <div class="col-12 col-md-12">
                                                    <div class="row">
                                                        <div class="col-12 offset-md-1 col-md-3">
                                                            <label class="form-label">Estimated Price</label>
                                                        </div>
                                                        <div class="col-12 col-md-8 ">
                                                            <div class="input-group mb-2 mt-2">
                                                                <span class="input-group-text">$</span>
                                                                <input type="text" class="form-control" id="price" />
                                                                <span class="input-group-text">.00</span>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 offset-md-1 col-md-3">
                                                            <label class="form-label">Additional Service Charge</label>
                                                        </div>
                                                        <div class="col-12 col-md-8 ">
                                                            <div class="input-group mb-2 mt-2">
                                                                <span class="input-group-text">$</span>
                                                                <input type="text" class="form-control" id="service" />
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
                                                        <div class="offset-0 offset-md-2 col-3 payment">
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
                                        <div class="col-12 col-md-6 border-end border-success">
                                            <div class="row">
                                                <div class="col-12 offset-md-1 col-md-3">
                                                    <label class="form-label">Domestic delivery cost</label>
                                                </div>
                                                <div class="col-12 col-md-8">
                                                    <div class="input-group mb-2 mt-2">
                                                        <span class="input-group-text">$.</span>
                                                        <input type="text" class="form-control" id="domestic" />
                                                        <span class="input-group-text">.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="row">
                                                <div class="col-12 offset-md-1 col-md-3">
                                                    <label class="form-label">Out of country delivery cost</label>
                                                </div>
                                                <div class="col-12 col-md-8">
                                                    <div class="input-group mb-2 mt-2">
                                                        <span class="input-group-text">$</span>
                                                        <input type="text" class="form-control" id="world" />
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

                                <div class="col-12 col-md-6">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">SRS Document</label>
                                        </div>

                                        <div class="col-12">
                                            <input type="text" class="form-control"
                                                placeholder="Enter google drive link to the SRS document." id="srsdoc" />
                                        </div>

                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Project
                                                Document</label>
                                        </div>

                                        <div class="col-12">
                                            <input type="text" class="form-control"
                                                placeholder="Enter google drive link to the Project document."
                                                id="projectdoc" />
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
                                                placeholder="Write the features and additional details of the product. (Maximum 600 characters.)"></textarea>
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
                                        <div class="offset-md-3 offset-1 col-10 col-md-6">
                                            <div class="row">
                                                <div class="col-3 border border-primary rounded" style="cursor: pointer;">
                                                    <img src="resources/addproductimg.svg" class="img-fluid"
                                                        style="width: 250px;" id="i0" />
                                                </div>
                                                <div class="col-3 border border-primary rounded" style="cursor: pointer;">
                                                    <img src="resources/addproductimg.svg" class="img-fluid"
                                                        style="width: 250px;" id="i1" />
                                                </div>
                                                <div class="col-3 border border-primary rounded" style="cursor: pointer;">
                                                    <img src="resources/addproductimg.svg" class="img-fluid"
                                                        style="width: 250px;" id="i2" />
                                                </div>
                                                <div class="col-3 border border-primary rounded" style="cursor: pointer;">
                                                    <img src="resources/addproductimg.svg" class="img-fluid"
                                                        style="width: 250px;" id="i3" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="offset-md-3 col-12 col-md-6 d-grid mt-3">
                                            <input type="file" class="d-none" multiple id="imageuploader" />
                                            <label for="imageuploader" class="col-12 btn btn-primary"
                                                onclick="changeProductImage();">Upload Images</label>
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

                                <div class="offset-md-4 col-12 col-md-4 d-grid mt-3 mb-3">
                                    <button class="btn btn-success" onclick="addProduct();">Save Product</button>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                <?php

} else {
    header("Location: home.php");
}

?>

            <?php include "footer.php"; ?>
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