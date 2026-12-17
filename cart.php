<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart | Bigmate</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="resources/bigmateIcon.png" />
    <style>
        .popover .popover-header {
            color: #808080;
        }
        .popover .popover-body {
            max-width: 250px;
        }
    </style>
</head>

<body class="bg-black">
    <div class="container-fluid">
        <div class="row">
            <?php include "header.php";
            include "connection.php";
            if (isset($_SESSION["user"])) {
                $user = $_SESSION["user"]["email"];
                $total = 0;
                $shipping = 0;
                ?>
                <div class="col-12 pt-2 bg-black ">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="watchlist.php">Watchlist</a></li>
                            <li class="breadcrumb-item active text-light" aria-current="page">Cart</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-12 border border-1 border-primary rounded mb-3  bg-dark">
                    <div class="row">
                        <div class="col-12">
                            <label class="form-label fs-1 fw-bold text-success">Cart &nbsp;<i
                                    class="bi bi-cart4 fs-1 text-success"></i></label>
                        </div>
                        <div class="col-12 col-md-6">
                            <hr />
                        </div>
                        <?php
                        //user from cart
                        $cart_rs = Database::search("SELECT * FROM `cart` WHERE `user_email`='" . $user . "'");
                        $cart_num = $cart_rs->num_rows;
                        if ($cart_num == 0) {
                            ?>
                            <!-- Empty View -->
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12 emptyCart"></div>
                                    <div class="col-12 text-center mb-2">
                                        <label class="form-label fs-1 fw-bold">
                                            You have no items in your Cart yet.
                                        </label>
                                    </div>
                                    <div class="offset-lg-4 col-12 col-md-4 mb-4 d-grid">
                                        <a href="home.php" class="btn btn-outline-info fs-3 fw-bold">
                                            Start Shopping
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- Empty View -->
                            <?php
                        } else {
                            ?>
                            <!-- products -->
                            <div class="col-12">
                                <div class="row">
                                    <div class="offset-lg-2 col-12 col-md-6 mb-3">
                                        <input type="text" class="form-control" placeholder="Search in Cart..." id="search" />
                                    </div>
                                    <div class="col-12 col-md-2 mb-3 d-grid">
                                        <button class="btn btn-outline-primary" onclick="cartSearch(0);">Search</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-8">
                                <div class="row">
                                    <?php
                                    for ($x = 0; $x < $cart_num; $x++) {
                                        $cart_data = $cart_rs->fetch_assoc();
                                        //search product from cart
                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $cart_data["product_id"] . "'");
                                        $product_data = $product_rs->fetch_assoc();
                                        //search product image from product_img
                                        $productImg_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $cart_data["product_id"] . "'");
                                        $productImg_data = $productImg_rs->fetch_assoc();
                                        //search product from product_has_colour
                                        $colour_rs = Database::search("SELECT * FROM `product_has_colour` INNER JOIN `theme` ON product_has_colour.theme_id=theme.id INNER JOIN `colour` ON product_has_colour.colour_id=colour.id WHERE `product_id`='" . $cart_data["product_id"] . "'");
                                        $colour_data = $colour_rs->fetch_assoc();
                                        //price from product + product quantity form cart
                                        $total = $total + (($product_data["price"]+$product_data["service_charge"])* $cart_data["quantity"]);
                                        //addres from user
                                        $address_rs = Database::search("SELECT * FROM `address`
                                         INNER JOIN `country` ON address.country_id=country.id  WHERE `user_email`='" . $user . "'");
                                        $address_data = $address_rs->fetch_assoc();
                                        //developer data
                                        $developer_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $product_data["user_email"] . "'");
                                        $developer_data = $developer_rs->fetch_assoc();
                                        //developer's user address from adress
                                        $developeraddress_rs = Database::search("SELECT * FROM `address`
                                         INNER JOIN `country` ON address.country_id=country.id  WHERE `user_email`='" . $product_data["user_email"] . "'");
                                        $developeraddress_data = $developeraddress_rs->fetch_assoc();
                                        $ship = 0;
                                        if ($address_data["country_id"] == $developeraddress_data["country_id"]) {
                                            $ship = $product_data["country_in"];
                                            $shipping = $shipping + $ship;
                                        } else {
                                            $ship = $product_data["country_out"];
                                            $shipping = $shipping + $ship;
                                        }
                                        ?>
                                        <div class="col-12">
                                            <hr />
                                        </div>
                                        <div class="class  offset-md-1 ">
                                            <div class="card mb-3 mx-0 col-12 col-md-10" style="background-color:#97d8f0;">
                                                <div class="row g-0">
                                                    <div class="col-md-12 mt-3 mb-3">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <span class="fw-bold text-black-50 fs-5">Developed by: </span>&nbsp;
                                                                <span class="fw-bold text-black fs-5">
                                                                    <?php echo $developer_data["first_name"] . " " . $developer_data["last_name"];
                                                                    ?>
                                                                </span>&nbsp;
                                                            </div>
                                                            <div class="col-6">
                                                                <span class="fw-bold text-black-50 fs-5">Contact Developer:
                                                                </span>&nbsp;
                                                                <a class="fw-bold fs-5"
                                                                    href="mailto:<?php echo $product_data["user_email"]; ?>"><?php echo $product_data["user_email"]; ?></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="col-md-5 col-11 ms-2 offset-md-1 mx-md-auto ">
                                                        <span class="d-inline-block" tabindex="0" data-bs-toggle="popover"
                                                            data-bs-trigger="hover focus"
                                                            data-bs-content="<?php echo $product_data["description"]; ?>"
                                                            title="Description">
                                                            <img src="<?php echo $productImg_data["path"]; ?>"
                                                                class="img-fluid rounded-start " style="max-width: 200px;">
                                                        </span>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="card-body">
                                                            <h3 class="card-title fst-italic fw-bold fs-1" style="color: #0000a0;">
                                                                <?php echo $product_data["title"]; ?>&nbsp;
                                                                <span
                                                                    class="fs-4 text-success">(<?php echo $product_data["version"]; ?>)</span>
                                                            </h3>
                                                            <span class="fw-bold text-black-50">Colour Theme :
                                                                <?php echo $colour_data["name"]; ?>&nbsp;</span>&nbsp;
                                                            <br>
                                                            <span class="fw-bold text-black-50 fs-5">Estimated Price :</span>&nbsp;
                                                            <span class="fw-bold text-black fs-5">$
                                                                <?php echo $product_data["price"]; ?> .00
                                                            </span>
                                                            <br>
                                                            <span class="fw-bold text-black-50 fs-5">Additional Service Charge
                                                                :</span>&nbsp;
                                                            <span class="fw-bold text-black fs-5">$
                                                                <?php echo $product_data["service_charge"]; ?> .00
                                                            </span>
                                                            <br><br>
                                                            <div class="row"></div>
                                                            <span class="fw-bold text-black-50 fs-5">Quantity :</span>&nbsp;
                                                            <input type="number"
                                                                class="mt-3 border border-2 border-secondary fs-4 fw-bold px-3 cardqtytext text-dark col-6"
                                                                min="0"
                                                                value="<?php echo $cart_data["quantity"]; ?>"
                                                                onchange="changeQuantity(<?php echo $cart_data['id']; ?>);"
                                                                id="quantity">
                                                            <br>
                                                            <span class="fw-bold text-black-50 fs-5">Additional Service Request
                                                                :</span>&nbsp;
                                                            <?php if ($cart_data["request"] == 1) { ?>
                                                                <input type="checkbox"
                                                                    style="width: 20px; height: 20px; margin-top: 5px;"
                                                                    id="servicerequest" value="1" checked
                                                                    onclick="additionalServiceRequest(<?php echo $cart_data['id']; ?>)"></input>
                                                            <?php } else { ?>
                                                                <input type="checkbox"
                                                                    style="width: 20px; height: 20px; margin-top: 5px;"
                                                                    id="servicerequest" value="2" uncheked
                                                                    onclick="additionalServiceRequest(<?php echo $cart_data['id']; ?>)"></input>
                                                            <?php } ?>
                                                            <br><br>
                                                            <span class="fw-bold text-black-50 fs-5">Delivery Fee :</span>&nbsp;
                                                            <span class="fw-bold text-black fs-5">$
                                                                <?php echo $ship; ?>.00
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="col-md-10 mt-3 mb-3 offset-md-1  col-11 ms-3 ms-md-4 ">
                                                        <div class="row">
                                                            <div class="col-6 col-md-5 ms-auto ">
                                                                <span class="fw-bold fs-5 text-black-50">Requested Total <i
                                                                        class="bi bi-info-circle text-primary"></i></span>
                                                            </div>
                                                            <div class="col-6 col-md-6 text-end">
                                                                <?php if ($cart_data["request"] == 1) { ?>
                                                                    <span class="fw-bold fs-5 text-black-50">$
                                                                        <?php echo (($product_data["price"] + $product_data["service_charge"]) * $cart_data["quantity"]) + $ship; ?>.00
                                                                    </span>
                                                                <?php } else { ?>
                                                                    <span class="fw-bold fs-5 text-black-50">$
                                                                        <?php echo ($product_data["price"] * $cart_data["quantity"]) + $ship; ?>.00
                                                                    </span>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-11 ms-2 col-md-12">
                                                            <a class="btn btn-outline-success mb-2 col-12 col-md-5 offset-md-1">Buy Now</a>
                                                            <a class="btn btn-outline-danger mb-2 col-12 col-md-5 "
                                                                onclick="deleteFromCart(<?php echo $cart_data['id']; ?>);">Remove</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php   }  ?>
                                </div>
                            </div>
                            <!-- products -->
                            <!-- summary -->
                            <div class="col-12 col-md-4 mt-auto">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label fs-3 fw-bold">Summary</label>
                                    </div>
                                    <div class="col-12">
                                        <hr />
                                    </div>
                                    <div class="col-6 mb-3">
                                        <span class="fs-6 fw-bold">Items (
                                            <?php echo $cart_num; ?>)
                                        </span>
                                    </div>
                                    <div class="col-6 text-end mb-3">
                                        <span class="fs-6 fw-bold">$
                                            <?php echo $total; ?> .00
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="fs-6 fw-bold">Shipping</span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="fs-6 fw-bold">$
                                            <?php echo $shipping; ?> .00
                                        </span>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <hr />
                                    </div>
                                    <div class="col-6 mt-2">
                                        <span class="fs-4 fw-bold">Total</span>
                                    </div>
                                    <div class="col-6 mt-2 text-end">
                                        <span class="fs-4 fw-bold">Rs.
                                            <?php echo $total + $shipping; ?> .00
                                        </span>
                                    </div>
                                    <div class="col-12 mt-3 mb-3 d-grid">
                                        <button class="btn btn-primary fs-5 fw-bold">CHECKOUT</button>
                                    </div>
                                </div>
                            </div>
                            <!-- summary -->
                            <?php  }     ?>
                    </div>
                </div>
                <?php
            } else {
                echo ("Please Login or Signup first.");
            }
            ?>
            <?php include "footer.php"; ?>
        </div>
    </div>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script>
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl)
        })

        function cartSearch() {
            document.getElementById("search")
        }
    </script>
</body>
</html>