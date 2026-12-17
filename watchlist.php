<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Watchlist | Bigmate</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/bigmateIcon.png" />

    <style>
        .btn:hover .bi-cart-plus-fill {
            color: white;
        }
    </style>


</head>

<body class="bg-black" style="overflow-x: hidden;">

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php";

            include "connection.php";

            if (isset($_SESSION["user"])) {
                $user = $_SESSION["user"]["email"];

                ?>

                <div class="col-12 pt-2 bg-black ">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="cart.php">Cart</a></li>
                            <li class="breadcrumb-item active text-light" aria-current="page">watchlist</li>
                        </ol>
                    </nav>
                </div>

                <div class="col-12 border border-1 border-primary rounded mb-3  bg-dark">
                    <div class="row">

                        <div class="col-12">
                            <label class="form-label fs-1 fw-bold text-success">watchlist &nbsp;<i
                                    class="bi bi-suit-heart-fill fs-1 text-success"></i></label>
                        </div>

                        <div class="col-12 col-md-6">
                            <hr />
                        </div>


                        <?php

                        //user from watchlist
                        $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `user_email`='" . $user . "'");
                        $watchlist_num = $watchlist_rs->num_rows;

                        if ($watchlist_num == 0) {
                            ?>
                            <!-- Empty View -->
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12 emptyWatchlist"></div>
                                    <div class="col-12 text-center mb-2">
                                        <label class="form-label fs-1 fw-bold">
                                            You have no items in your Watchlist yet.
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

                            <!-- have products -->
                            <div class="col-12 col-md-8">
                                <div class="row">
                                    <div class="offset-lg-2 col-12 col-md-6 mb-3">
                                        <input type="text" class="form-control" placeholder="Search in Watchlist..." />
                                    </div>
                                    <div class="col-12 col-md-2 mb-3 d-grid">
                                        <button class="btn btn-outline-primary" onclick="basicSearch(0);">Search</button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <hr />
                            </div>

                            <div class="col-12">
                                <div class="row justify-content-center gap-2 gap-md-3">

                                    <?php
                                    for ($x = 0; $x < $watchlist_num; $x++) {
                                        $watchlist_data = $watchlist_rs->fetch_assoc();

                                        //search product from watchlist
                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $watchlist_data["product_id"] . "'");
                                        $product_data = $product_rs->fetch_assoc();

                                        //search product image from product_img
                                        $productImg_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $watchlist_data["product_id"] . "'");
                                        $productImg_data = $productImg_rs->fetch_assoc();

                                        //search product from product_has_colour
                                        $colour_rs = Database::search("SELECT * FROM `product_has_colour` INNER JOIN `theme` ON product_has_colour.theme_id=theme.id INNER JOIN `colour` ON product_has_colour.colour_id=colour.id WHERE `product_id`='" . $watchlist_data["product_id"] . "'");
                                        $colour_data = $colour_rs->fetch_assoc();


                                        //developer data
                                        $developer_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $product_data["user_email"] . "'");
                                        $developer_data = $developer_rs->fetch_assoc();

                                        //developer's user address from adress
                                        $developeraddress_rs = Database::search("SELECT * FROM `address`
                                         INNER JOIN `country` ON address.country_id=country.id  WHERE `user_email`='" . $product_data["user_email"] . "'");
                                        $developeraddress_data = $developeraddress_rs->fetch_assoc();
                                        ?>

                                        <div class="card col-12 col-md-6 mt-2 mb-2 "
                                            style="width: 25rem; background-color:#97d8f0;">

                                            <?php
                                            $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $product_data["id"] . "'");
                                            $img_data = $img_rs->fetch_assoc();
                                            ?>

                                            <img src="<?php echo $img_data["path"]; ?>" class="card-img-top img-thumbnail mt-2"
                                                style="height: 180px;" />
                                            <div class="card-body ms-0 m-0 text-center">
                                                <h5 class="card-title fw-bold fs-6 text-dark"><?php echo $product_data["title"]; ?>
                                                </h5>

                                                <span class="badge text-bg-info">
                                                    <?php echo $product_data["version"]; ?></span><br /><br />
                                                <span class="card-text text-black-50 mb-1 fst-italic ">Colour Theme :
                                                    <?php echo $colour_data["name"]; ?>&nbsp;</span>&nbsp;
                                                <br />
                                                <span class="card-text text-primary">$
                                                    <?php echo $product_data["price"]; ?> .00</span><br />
                                                <span class="card-text text-success fw-bold">by&nbsp;
                                                    <?php echo $product_data["user_email"]; ?> </span><br /><br />
                                                <a href='#' class="col-12 btn btn-outline-success">Buy Now</a>
                                                <button class="col-12 btn btn-outline-dark mt-2 bi bi-cart-plus-fill fs-5"
                                                    onclick="addToCart(<?php echo $product_data['id']; ?>);">
                                                    
                                                </button>
                                                <a class="btn btn-outline-danger col-12 mt-2"
                                                    onclick="deleteFromWatchlist(<?php echo $watchlist_data['id']; ?>);">Remove</a>
                                                </button>

                                            </div>
                                        </div>

                                        <?php
                                    }
                                    ?>



                                </div>
                            </div>


                            <?php
                        }

                        ?>
                    </div>
                </div>
            </div>



            <?php
            } else {
                ?>
            <script>
                window.location = "home.php";
            </script>
            <?php
            }

            ?>

        <?php include "footer.php"; ?>
    </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>