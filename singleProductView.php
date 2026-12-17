<?php
include "connection.php";

if (isset($_GET["id"])) {

    $product = $_GET["id"];

    $product_rs = Database::search("SELECT product.id, product.price, product.description,
    product.title, product.released_date, product.version, 
    product.user_email, product.service_charge, 
    product.country_in, product.country_out, product.srs, 
    product.projectdoc, product.category_id, 
    category.name AS categoryname 
    FROM product 
    INNER JOIN category ON product.category_id = category.id 
    WHERE product.id ='" . $product . "'");

    $product_num = $product_rs->num_rows;
    if ($product_num == 1) {

        $product_data = $product_rs->fetch_assoc();

        ?>
        <!DOCTYPE html>
        <html>

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <title><?php echo $product_data["title"]; ?> | Bigmate</title>

            <link rel="stylesheet" href="bootstrap.css" />
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
            <link rel="stylesheet" href="style.css" />

            <link rel="icon" href="resources/bigmateIcon.png" />
        </head>

        <body class="bg-black" style="overflow-x: hidden;">

            <div class="container-fluid mx-0">
                <div class="row">

                    <?php include "header.php"; ?>

                    <div class="col-12  bg-black singleProduct ">
                        <div class="row">

                            <div class="col-12" style="padding: 10px;">
                                <div class="row">

                                    <div class="col-12 col-md-2 order-2 order-md-1">
                                        <ul>

                                            <?php
                                            $image_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $product . "'");
                                            $image_num = $image_rs->num_rows;
                                            $img = array();

                                            if ($image_num != 0) {
                                                for ($x = 0; $x < $image_num; $x++) {
                                                    $image_data = $image_rs->fetch_assoc();
                                                    $img[$x] = $image_data["path"];
                                                    ?>
                                                    <li class="d-flex flex-column justify-content-center align-items-center 
                                border border-1 border-light mb-1">
                                                        <img src="<?php echo $img[$x]; ?>" class="img-thumbnail mt-1 mb-1"
                                                            id="productImg<?php echo $x; ?>"
                                                            onclick="loadMainImg(<?php echo $x; ?>);" />
                                                    </li>
                                                    <?php
                                                }
                                            } else {
                                                ?>
                                                <li class="d-flex flex-column justify-content-center align-items-center 
                                                   border border-1 border-light mb-1">
                                                    <img src="resources/empty.svg" class="img-thumbnail mt-1 mb-1" />
                                                </li>
                                                <li class="d-flex flex-column justify-content-center align-items-center 
                                                border border-1 border-light mb-1">
                                                    <img src="resources/empty.svg" class="img-thumbnail mt-1 mb-1" />
                                                </li>
                                                <li class="d-flex flex-column justify-content-center align-items-center 
                                                border border-1 border-light mb-1">
                                                    <img src="resources/empty.svg" class="img-thumbnail mt-1 mb-1" />
                                                </li>
                                                <?php
                                            }
                                            ?>


                                        </ul>
                                    </div>

                                    <div class="col-md-4 order-2 order-md-1 d-none d-md-block container">
                                        <div class="row">
                                            <div class="col-12 align-items-center border border-1 border-light">
                                                <div class="mainImg" id="mainImg"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 order-3">
                                        <div class="row">
                                            <div class="col-12">

                                                <div class="row border-bottom ">
                                                    <div class="col-12 my-2">
                                                        <span
                                                            class="fs-1 fst-italic fw-bold text-success"><?php echo $product_data["title"]; ?></span>
                                                        &nbsp;<span
                                                            class="fs-4 text-warning">(<?php echo $product_data["version"]; ?>)</span>
                                                    </div>
                                                </div>

                                                <div class="row border-bottom border-light ">
                                                    <div class="col-12 my-2">
                                                        <span class="badge">
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>

                                                            &nbsp;&nbsp;&nbsp;

                                                            <label class="fs-6 text-info fw-bold">4.5 Stars | 39 Reviews and
                                                                Ratings</label>
                                                        </span>
                                                    </div>
                                                </div>

                                                <?php
                                                $price = $product_data["price"];
                                                $service = $product_data["service_charge"];
                                                $total = ($price + $service);
                                                $discount = ($total / 100) * 5;
                                                $new_price = $total - $discount;
                                                $difference = $total - $new_price;
                                                ?>

                                                <div class="row border-bottom border-light">
                                                    <div class="col-12 my-2">
                                                        <div class="row">
                                                            <div class="col-12 text-light">
                                                                <label class=" fs-5">Estimated Price : </label>
                                                                <span class="fs-4 text-success fw-bold">
                                                                    $ <?php echo $price; ?> .00
                                                                </span>
                                                            </div>

                                                            <div class="col-12 text-light">
                                                                <label class=" fs-5">Additional Service : </label>
                                                                <span class="fs-4 text-success fw-bold">
                                                                    $ <?php echo $service; ?> .00
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row border-bottom border-light">
                                                    <div class="col-12 my-2">
                                                        <span class="fs-4 text-danger fw-bold text-decoration-line-through">
                                                            $ <?php echo $total; ?> .00
                                                        </span>
                                                        &nbsp;&nbsp; | &nbsp;&nbsp;
                                                        <span class="fs-4 text-warning fw-bold">
                                                            $ <?php echo $new_price; ?> .00
                                                        </span>
                                                        &nbsp;&nbsp; | &nbsp;&nbsp;
                                                        <span class="fs-4 fw-bold text-success">
                                                            Save&nbsp; $ <?php echo $difference; ?> .00 (5%)
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="row border-bottom border-light">
                                                    <div class="col-12 my-2">
                                                        <span class="fs-5 text-primary"><b>Warrenty : </b>6 Months
                                                            Warrenty</span><br />
                                                        <span class="fs-5 text-primary"><b>Return Policy : </b>1 Months Return
                                                            Policy</span><br />
                                                    </div>
                                                </div>

                                                <div class="row border-bottom border-light">
                                                    <div class="col-12 my-2">
                                                        <div class="row">

                                                            <?php
                                                            //developer
                                                            $developer_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $product_data["user_email"] . "'");
                                                            $developer_data = $developer_rs->fetch_assoc();

                                                            //product orders
                                                            $orders_rs = Database::search("SELECT SUM(quantity) AS total_quantity 
                                                            FROM `order` WHERE product_id = '" . $product . "'");
                                                            $orders_data = $orders_rs->fetch_assoc();
                                                            ?>

                                                            <div
                                                                class="col-12 col-md-6 border border-1 border-light text-center">
                                                                <span class="fs-5 text-primary"><b>Developed By :
                                                                    </b><?php echo $developer_data["first_name"]; ?>&nbsp;<?php echo $developer_data["last_name"]; ?></span>
                                                            </div>
                                                            <div
                                                                class="col-12 col-md-6 border border-1 border-light text-center">
                                                                <?php if (!empty($orders_data) && $orders_data['total_quantity'] > 0) { ?>
                                                                    <span class="fs-5 text-primary"><b>Sold:
                                                                        </b><?php echo $orders_data["total_quantity"]; ?>&nbsp;Items</span>
                                                                <?php } else { ?>
                                                                    <span class="fs-5 text-primary"><b>Sold: </b>0 Items</span>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div
                                                                class="my-2  col-12 col-md-8 border border-2 border-danger rounded mx-auto">
                                                                <div class="row">
                                                                    <div class=" col-2 border-end border-2 border-danger">
                                                                        <img src="resources/discount.png"
                                                                            style="height:70px; width: 70px; margin-left:-15px; margin-top:-5px; margin-bottom: -5px;" />
                                                                    </div>
                                                                    <div class="col-9 col-md-10">
                                                                        <span class="fs-5 text-danger fw-bold">
                                                                            Stand a chance to get 5% discount by using VISA or
                                                                            MASTER
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-12">
                                                    <div class="row border-top border-light">

                                                        <div class="col-md-6">
                                                            <div class="col-12">
                                                                <span class="fw-bold text-light fs-5">Quantity:</span>&nbsp;
                                                                <input type="number"
                                                                    class="mt-3 border border-2 border-secondary fs-4 fw-bold px-3 cardqtytext text-dark col-6"
                                                                    min="0" id="quantity" style="height: 28px;">
                                                            </div>
                                                            <div class="col-12 mt-3">
                                                                <span class="fw-bold text-light fs-5">Additional
                                                                    Service:</span>&nbsp;
                                                                <input type="checkbox"
                                                                    style="width: 20px; height: 20px; margin-top: 5px;"
                                                                    id="servicerequest" value="1">
                                                            </div>
                                                            <div class="col-12 mt-3">
                                                                <span class="fw-bold text-success fs-5">Amount:</span>&nbsp;
                                                                <span id="amount"
                                                                    class="fs-4 text-info fw-bold fst-italic">0.00</span>
                                                            </div>
                                                        </div>

                                                        <div
                                                            class="col-10 col-md-6 d-flex flex-column align-items-start mx-auto">
                                                            <button
                                                                class="btn btn-success mt-2 bi bi-cart-plus-fill fs-6 col-12"
                                                                type="submit" id="payhere-payment"
                                                                onclick="payNow(<?php echo $product; ?>);">Buy
                                                                Now</button>
                                                            <button
                                                                class="btn btn-warning mt-2 bi bi-cart-plus-fill fs-6 col-12"
                                                                onclick="addToCart(<?php echo $product_data['id']; ?>);"></button>
                                                            <button
                                                                class="btn btn-primary mt-2 bi bi-heart-fill text-danger fs-6 col-12"
                                                                onclick="addToWatchlist(<?php echo $product_data['id']; ?>);"></button>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>



                                        </div>

                                    </div>

                                </div>


                                <div class="col-12 py-2 p-2">
                                    <div class="row mt-2 gap-2 gap-md-0">


                                        <!-- details-->
                                        <?php
                                        $colour_rs = Database::search("SELECT  product_has_colour.product_id, product_has_colour.colour_id, product_has_colour.secondary, product_has_colour.theme_id, product_has_colour.extra,
                                        colour.colour AS colour_name, theme.name AS theme_name         
                                        FROM product_has_colour
                                        INNER JOIN colour ON product_has_colour.colour_id = colour.id
                                        INNER JOIN theme ON product_has_colour.theme_id = theme.id 
                                        WHERE product_has_colour.product_id = '" . $product . "'");
                                        $colour_num = $colour_rs->num_rows;
                                        $colour_data = $colour_rs->fetch_assoc();
                                        ?>
                                        <div
                                            class="col-12 col-md-6 bg-dark border-1 border-light border justify-content-start rounded">
                                            <div class="row mx-auto gap-2">

                                                <div class="col-12 ">
                                                    <div class="col-12 ">
                                                        <div class="col-12 text-center  border-1 border-bottom">
                                                            <span class="fs-4 fw-bold">Product Details</span>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-6 mt-2">
                                                            <label class="form-label fs-4">Colour Theme : </label>
                                                            <label
                                                                class="form-label fs-5 fw-bold text-primary"><?php echo $colour_data["theme_name"]; ?></label>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label fs-4 ">Main Colour : </label>
                                                            <label
                                                                class="form-label fs-5 fw-bold text-primary"><?php echo $colour_data["colour_name"]; ?></label>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-6">
                                                            <label class="form-label fs-4">Secondary Colour : </label>
                                                            <input type="color"
                                                                style="height: 17px; border: none; pointer-events: none;"
                                                                value="<?php echo $colour_data['secondary']; ?>">
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label fs-4 ">Extra Colour : </label>
                                                            <input type="color"
                                                                style="height: 17px; border: none; pointer-events: none;"
                                                                value="<?php echo $colour_data['extra']; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <label class="col-12 fs-4">SRS Document:</label>
                                                        <a target="_blank"
                                                            class="text-primary fst-italic d-block text-break mx-auto fs-5"
                                                            href="<?php echo $product_data['srs']; ?>">
                                                            <?php echo $product_data['srs']; ?>
                                                        </a>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <label class="col-12 fs-4 ">Project Document : </label>
                                                        <a target="_blank"
                                                            class="text-primary fst-italic d-block text-break mx-auto fs-5"
                                                            href="<?php echo $product_data["projectdoc"]; ?>"
                                                            readonly><?php echo $product_data["projectdoc"]; ?></a>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <label class="form-label fs-4">Description : </label>
                                                        <div class="col-12 mx-auto">
                                                            <textarea cols="30" rows="10" class="form-control"
                                                                readonly><?php echo $product_data["description"]; ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-12">
                                                            <label class="form-label fs-4 fw-bold">Contact Developer : </label>
                                                            <a class="form-label fs-4 fw-bold"
                                                                href="mailto:<?php echo $product_data["user_email"]; ?>">
                                                                <?php echo $product_data["user_email"]; ?>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- details-->

                                        <!-- feedback-->
                                        <?php
                                        $feedback_rs = Database::search("SELECT * FROM `feedback` INNER JOIN `user` ON 
                                        feedback.user_email=user.email WHERE `product_id`='" . $product . "'
                                        ORDER BY `date` DESC");
                                        $feedback_num = $feedback_rs->num_rows;

                                        if (!$feedback_num == 0) {

                                            ?>

                                            <div
                                                class="col-12 col-md-6 bg-dark border-1 border-light border justify-content-start rounded">

                                                <div class="col-12 text-center border-1 border-bottom">
                                                    <span class="fs-4 fw-bold">Feedbacks</span>
                                                </div>

                                                <div class="col-12 ">

                                                    <div class="row mx-auto gap-2">
                                                        <div class="row text-center mt-2">
                                                            <div class="col-4">
                                                                <label
                                                                    class="form-label fs-5 bi bi-emoji-smile-fill text-success">&nbsp;:&nbsp;</label>
                                                                <?php
                                                                $positive_rs = Database::search("SELECT COUNT(type_id) AS count FROM `feedback` WHERE product_id = '" . $product . "' AND type_id = '1'");
                                                                $positive_data = $positive_rs->fetch_assoc();
                                                                ?>
                                                                <label
                                                                    class="form-label fs-5 fw-bold text-success"><?php echo !empty($positive_data) ? $positive_data["count"] : 0; ?>
                                                                    &nbsp;Feedbacks</label>
                                                            </div>

                                                            <div class="col-4">
                                                                <label
                                                                    class="form-label fs-5 bi bi-emoji-neutral-fill text-warning">&nbsp;:&nbsp;</label>
                                                                <?php
                                                                $neutral_rs = Database::search("SELECT COUNT(type_id) AS count FROM `feedback` WHERE product_id = '" . $product . "' AND type_id = '2'");
                                                                $neutral_data = $neutral_rs->fetch_assoc();
                                                                ?>
                                                                <label
                                                                    class="form-label fs-5 fw-bold text-warning"><?php echo !empty($neutral_data) ? $neutral_data["count"] : 0; ?>
                                                                    &nbsp;Feedbacks</label>
                                                            </div>

                                                            <div class="col-4">
                                                                <label
                                                                    class="form-label fs-5 bi bi-emoji-frown-fill text-danger">&nbsp;:&nbsp;</label>
                                                                <?php
                                                                $negative_rs = Database::search("SELECT COUNT(type_id) AS count FROM `feedback` WHERE product_id = '" . $product . "' AND type_id = '3'");
                                                                $negative_data = $negative_rs->fetch_assoc();
                                                                ?>
                                                                <label
                                                                    class="form-label fs-5 fw-bold text-danger"><?php echo !empty($negative_data) ? $negative_data["count"] : 0; ?>
                                                                    &nbsp;Feedbacks</label>
                                                            </div>
                                                        </div>



                                                        <div class="col-12 mt-1 mx-1 b-1">
                                                            <div class="row border border-1 border-light rounded mb-3 me-0"
                                                                style="height: 600px; overflow-y: auto; overflow-x: hidden;">

                                                                <?php
                                                                for ($y = 0; $y < $feedback_num; $y++) {
                                                                    $feedback_data = $feedback_rs->fetch_assoc();

                                                                    ?>

                                                                    <div class="col-12 border-bottom border-1 border-primary">
                                                                        <div class="row">
                                                                            <div
                                                                                class="col-10 mt-1 mb-1 ms-0 fs-5 text-info fst-italic">
                                                                                <?php echo $feedback_data["first_name"] . " " . $feedback_data["last_name"]; ?>
                                                                            </div>
                                                                            <div class="col-2 mt-1 mb-1 me-0k">

                                                                                <?php

                                                                                if ($feedback_data["type_id"] == 1) {
                                                                                    ?><span class="badge bg-success"
                                                                                        style="color:#3e3e3e;">Positive</span><?php
                                                                                } else if ($feedback_data["type_id"] == 2) {
                                                                                    ?><span class="badge bg-warning"
                                                                                            style="color:#3e3e3e;">Neutral</span><?php
                                                                                } else if ($feedback_data["type_id"] == 3) {
                                                                                    ?><span class="badge bg-danger"
                                                                                                style="color:#3e3e3e;">Negative</span><?php
                                                                                }

                                                                                ?>

                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <b><?php echo $feedback_data["feedback"]; ?></b>
                                                                        </div>
                                                                        <div class="offset-6 col-6 text-end">
                                                                            <label class="form-label fs-6"
                                                                                style="color:#c0c0c0"><?php echo $feedback_data["date"]; ?></label>
                                                                        </div>
                                                                    </div>


                                                                <?php } ?>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                        <?php } else { ?>

                                            <div
                                                class="col-12 col-md-6 bg-dark border-1 border-light border justify-content-start rounded">
                                                <div class="col-12 text-center border-1 border-bottom">
                                                    <span class="fs-4 fw-bold">Feedbacks</span>
                                                </div>

                                                <div class="col-12 mt-4 p-3">
                                                    <img src="resources/feedback.png" class="col-11 rounded mx-auto d-block py-2">
                                                    <label class="fs-3 text-light fw-bold text-center col-12">No Feedbacks
                                                        Yet...</label>
                                                </div>

                                            </div>

                                        <?php } ?>
                                        <!-- feedback-->



                                    </div>


                                </div>


                            </div>


                        </div>
                    </div>

                    <?php include "footer.php"; ?>

                </div>
            </div>

            <script src="bootstrap.bundle.js"></script>
            <script src="script.js"></script>
            <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const price = <?php echo $price; ?>;
                    const serviceCharge = <?php echo $service; ?>;
                    const quantityInput = document.getElementById('quantity');
                    const serviceCheckbox = document.getElementById('servicerequest');
                    const amountSpan = document.getElementById('amount');

                    function calculateAmount() {
                        let quantity = parseInt(quantityInput.value) || 0;
                        let total = price * quantity;
                        if (serviceCheckbox.checked) {
                            total += serviceCharge;
                        }
                        let discount = (total / 100) * 5;
                        let newPrice = total - discount;
                        amountSpan.textContent = newPrice.toFixed(2);
                    }

                    quantityInput.addEventListener('input', calculateAmount);
                    serviceCheckbox.addEventListener('change', calculateAmount);
                });
            </script>
        </body>

        </html>
        <?php

    } else {
        echo ("Sorry for the inconvenience.Please try again later.");
    }
} else {
    echo ("Something Went Wrong.");
}

?>