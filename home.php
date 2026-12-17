<?php
include "connection.php";
?>
<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Bigmate</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="resources/bigmateIcon.png" />
</head>

<body style="background-color:black;">
    <div class="container-fluid">
        <div class="row">
            <?php include "header.php"; ?>
            <hr />
            <div class="col-12 justify-content-center">
                <div class="row mb-3">
                    <div class="offset-4 offset-md-1 col-4 col-md-1 logo" style="height: 60px;"></div>
                    <div class="col-12 col-md-6">
                        <div class="input-group mt-3 mb-3">
                            <input type="text" class="form-control" aria-label="Text input with dropdown button"
                                id="basic_search_txt">
                            <select class="form-select" style="max-width: 250px;" id="basic_search_select">
                                <option style="max-width: 250px; color:Black;" value="0">All Categories</option>
                                <?php
                                $category_rs = Database::search("SELECT * FROM `category`");
                                $category_num = $category_rs->num_rows;
                                for ($x = 0; $x < $category_num; $x++) {
                                    $category_data = $category_rs->fetch_assoc();
                                    ?>
                                    <option style="max-width: 250px;" class="text-dark"
                                        value="<?php echo $category_data["id"]; ?>">
                                        <?php echo $category_data["name"]; ?>
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-2 d-grid">
                        <button class="btn btn-primary mt-3 mb-3">Search</button>
                    </div>
                    <div class="col-12 col-md-2 mt-2 mt-md-4 text-center text-md-start">
                        <a href="advancedSearch.php" class="text-decoration-none link-secondary fw-bold">Advanced</a>
                    </div>
                </div>
            </div>
            <hr />
            <div class="col-12" id="basicSearchResult">
                <div class="row">
                    <!-- Carousel -->
                    <div class="col-12 d-none d-md-block mb-3">
                        <div class="row">
                            <div id="carouselExampleIndicators" class="offset-2 col-8 carousel slide"
                                data-bs-ride="true">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleIndicators"
                                        data-bs-slide-to="0" class="active" aria-current="true"
                                        aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators"
                                        data-bs-slide-to="1" aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators"
                                        data-bs-slide-to="2" aria-label="Slide 3"></button>
                                </div>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="resources/slider_images/development.jpg "
                                            class="d-block img-thumbnail poster-img-1" />
                                        <div class="carousel-caption d-none d-md-block poster-caption">
                                            <h5 class="poster-title text-white ">Welcome to Bigmate Softwares</h5>
                                            <p class="poster-txt text-warning">The World's Best Online Software store By
                                                One Click.</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="resources/slider_images/fullstack.png"
                                            class="d-block img-thumbnail poster-img-1" />
                                    </div>
                                    <div class="carousel-item">
                                        <img src="resources/slider_images/apps.png "
                                            class="d-block img-thumbnail poster-img-1" />
                                        <div class="carousel-caption d-none d-md-block poster-caption-1">
                                            <h5 class="poster-title text-dark">High-quality Services....</h5>
                                            <p class="poster-txt text-white">Experience high quality services at lowest
                                                prices with us.</p>
                                        </div>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Carousel -->
                    <?php
                    $category_rs2 = Database::search("SELECT * FROM `category`");
                    $category_num2 = $category_rs2->num_rows;
                    for ($y = 0; $y < $category_num2; $y++) {
                        $category_data2 = $category_rs2->fetch_assoc();
                        ?>
                        <!-- Category Name -->
                        <div class="col-12 mt-3 mb-3">
                            <a href="#" class="text-decoration-none text-primary fs-3 fw-bold">
                                <?php echo $category_data2["name"]; ?>
                            </a> &nbsp;&nbsp;
                            <a href="#" class="text-decoration-none fs-6" style="color:#B0F7F7;">See All &nbsp;&rarr;</a>
                        </div>
                        <!-- Category Name -->
                        <!-- products -->
                        <div class="col-12 mb-3">
                            <div class="row border border-primary">
                                <div class="col-12">
                                    <div class="row justify-content-center gap-2">
                                        <?php
                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `category_id`='" . $category_data2["id"] . "' 
                                    ORDER BY `released_date` DESC LIMIT 4 OFFSET 0");
                                        $product_num = $product_rs->num_rows;
                                        for ($z = 0; $z < $product_num; $z++) {
                                            $product_data = $product_rs->fetch_assoc();
                                            ?>
                                            <div class="card col-6 col-md-2 mt-2 mb-2 "
                                                style="width: 18rem; background-color:#ade0f3;">
                                                <?php
                                                $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $product_data["id"] . "'");
                                                $img_data = $img_rs->fetch_assoc();
                                                //search product from product_has_colour
                                                $colour_rs = Database::search("SELECT * FROM `product_has_colour` INNER JOIN `theme` ON product_has_colour.theme_id=theme.id INNER JOIN `colour` ON product_has_colour.colour_id=colour.id WHERE `product_id`='" . $product_data["id"] . "'");
                                                $colour_data = $colour_rs->fetch_assoc();
                                                ?>
                                                <img src="<?php echo $img_data["path"]; ?>"
                                                    class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                                <div class="card-body ms-0 m-0 text-center">
                                                    <h5 class="card-title fw-bold fs-6 text-dark">
                                                        <?php echo $product_data["title"]; ?>
                                                    </h5>
                                                    <span
                                                        class="badge text-bg-info"><?php echo $product_data["version"]; ?></span>
                                                    <br /><br />
                                                    <span class="card-text text-black-50 mb-1 fst-italic">Colour Theme :
                                                        <?php echo $colour_data["name"]; ?>&nbsp;</span>&nbsp;
                                                    <br />
                                                    <span class="card-text text-black-50 mb-1 fst-italic">Colour :
                                                        <?php echo $colour_data["name"]; ?>&nbsp;</span>&nbsp;
                                                    <br />
                                                    <span class="card-text text-primary">$
                                                        <?php echo $product_data["price"]; ?> .00</span><br />
                                                    <span class="card-text text-success fw-bold">by&nbsp;
                                                        <?php echo $product_data["user_email"]; ?> </span><br /><br />
                                                    <a href='<?php echo "singleProductView.php?id=" . ($product_data["id"]); ?>'
                                                        class="col-12 btn btn-success fs-6">Buy Now</a>
                                                    <button class="col-12 btn btn-dark mt-2 bi bi-cart-plus-fill fs-6"
                                                        onclick="addToCart(<?php echo $product_data['id']; ?>);">
                                                    </button>
                                                    <button
                                                        class="col-12 btn btn-primary mt-2 bi bi-heart-fill text-danger fs-6"
                                                        onclick="addToWatchlist(<?php echo $product_data['id']; ?>);">
                                                    </button>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- products -->
                    <?php } ?>
                </div>
            </div>
            <?php include "footer.php"; ?>
        </div>
    </div>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>