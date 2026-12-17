<?php

session_start();
include "connection.php";

if (isset($_SESSION["user"])) {
    $email = $_SESSION["user"]["email"];
    $pageno;

    ?>
    <!DOCTYPE html>

    <html>

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>My Products | Bigmate</title>

        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
        <link rel="stylesheet" href="style.css" />

        <link rel="icon" href="resources/bigmateIcon.png" />
    </head>


    <body class="bg-black">

        <div class="container-fluid">
            <div class="row">

                <!-- header -->
                <div class="col-12 text-start text-md-center" style="background-color:#010152;">
                    <label class="form-label text-light fw-bold fs-1 col-10 col-md-11 ">My Products</label>
                    <a class="col-2 col-md-1 col-md-3 ms-5 ms-md-0 mt-1" href="developerHome.php"><i
                            class="bi bi-speedometer2 h1"></i></a>
                </div>
                <!-- header -->

                <!-- body -->
                <div class="col-12">
                    <div class="row">
                        <!-- filter -->
                        <div class="col-11 col-lg-2 mx-3 my-3 border border-primary rounded">
                            <div class="row">
                                <div class="col-12 mt-3 fs-5">
                                    <div class="row">

                                        <div class="col-12">
                                            <label class="form-label fw-bold fs-3">Sort Products</label>
                                        </div>
                                        <div class="col-11">
                                            <div class="row">
                                                <div class="col-10">
                                                    <input type="text" placeholder="Search..." class="form-control"
                                                        id="s" />
                                                </div>
                                                <div class="col-1 p-1">
                                                    <label class="form-label"><i class="bi bi-search fs-5"></i></label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold">Active Time</label>
                                        </div>
                                        <div class="col-12">
                                            <hr style="width: 80%;" />
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="r1" id="n">
                                                <label class="form-check-label" for="n">
                                                    Newest to oldest
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="r1" id="o">
                                                <label class="form-check-label" for="o">
                                                    Oldest to newest
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12 mt-3">
                                            <label class="form-label fw-bold">By quantity</label>
                                        </div>
                                        <div class="col-12">
                                            <hr style="width: 80%;" />
                                        </div>

                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="r2" id="h">
                                                <label class="form-check-label" for="h">
                                                    High to low
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="r2" id="l">
                                                <label class="form-check-label" for="l">
                                                    Low to high
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12 mt-3">
                                            <label class="form-label fw-bold">By condition</label>
                                        </div>
                                        <div class="col-12">
                                            <hr style="width: 80%;" />
                                        </div>

                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="r3" id="b">
                                                <label class="form-check-label" for="b">
                                                    Brandnew
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="r3" id="u">
                                                <label class="form-check-label" for="u">
                                                    Used
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12 text-center mt-3 mb-3">
                                            <div class="row g-2">
                                                <div class="col-12 col-lg-6 d-grid">
                                                    <button class="btn btn-success fw-bold"
                                                        onclick="sort1(0);">Sort</button>
                                                </div>
                                                <div class="col-12 col-lg-6 d-grid">
                                                    <button class="btn btn-primary fw-bold"
                                                        onclick="clearSort();">Clear</button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- filter -->

                        <!-- product -->
                        <div class="col-12 col-lg-9 mt-3 mb-3 bg-dark">
                            <div class="row" id="sort">

                                <div class="offset-1 col-10 text-center mx-auto">
                                    <div class="row justify-content-center">

                                        <?php

                                        if (isset($_GET["page"])) {
                                            $pageno = $_GET["page"];
                                        } else {
                                            $pageno = 1;
                                        }

                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `user_email`='" . $email . "'");
                                        $product_num = $product_rs->num_rows;

                                        $results_per_page = 4;
                                        $number_of_pages = ceil($product_num / $results_per_page);

                                        $page_results = ($pageno - 1) * $results_per_page;
                                        $selected_rs = Database::search("SELECT * FROM `product` WHERE `user_email`='" . $email . "' 
                                        LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

                                        $selected_num = $selected_rs->num_rows;
                                        for ($x = 0; $x < $selected_num; $x++) {
                                            $selected_data = $selected_rs->fetch_assoc();
                                            ?>


                                            <!-- card -->
                                            <div class="card mb-3 mt-3 col-12 col-lg-6 mx-auto"
                                                style="background-color:#ade0f3;">
                                                <div class="row">
                                                    <div class="col-md-4 mt-2">

                                                        <?php
                                                        $product_img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $selected_data["id"] . "'");
                                                        $product_img_data = $product_img_rs->fetch_assoc();

                                                        //search product from product_has_colour
                                                        $colour_rs = Database::search("SELECT * FROM `product_has_colour` INNER JOIN `theme` ON product_has_colour.theme_id=theme.id INNER JOIN `colour` ON product_has_colour.colour_id=colour.id WHERE `product_id`='" . $selected_data["id"] . "'");
                                                        $colour_data = $colour_rs->fetch_assoc();
                                                        ?>

                                                        <img src="<?php echo $product_img_data["path"]; ?>"
                                                            class="img-fluid rounded-start img-thumbnail" />
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="card-body">
                                                            <h5 class="card-title fw-bold  fs-4 fst-italic "
                                                                style="color:#010152;">
                                                                <?php echo $selected_data["title"]; ?>
                                                            </h5>
                                                            <span class="badge text-bg-info">
                                                                <?php echo $selected_data["version"]; ?></span><br /><br />
                                                            <span class="card-text text-black-50 mb-1 fst-italic">Colour Theme :
                                                                <?php echo $colour_data["name"]; ?>&nbsp;</span>&nbsp;
                                                            <br />
                                                            <span class="card-text text-primary">$
                                                                <?php echo $selected_data["price"]; ?> .00</span><br />
                                                            <br />

                                                            <div class="row">
                                                                <div class="col-12 d-grid">
                                                                    <div class="row  gap-1">
                                                                        <a href='<?php echo "productView.php?id=" . ($selected_data["id"]); ?>'
                                                                            class="btn btn-success col-md-3 bi bi-eye "></a>
                                                                        <button class="btn btn-warning fw-bold col-md-4"
                                                                            onclick="sendId('<?php echo $selected_data['id']; ?>');">Update</button>
                                                                        <button id="<?php echo $selected_data['id']; ?>"
                                                                            onclick="removeProduct('<?php echo $selected_data['id']; ?>');"
                                                                            class="btn btn-danger bi bi-trash  col-md-3"></button>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- card -->

                                            <?php
                                        }

                                        ?>


                                    </div>
                                </div>

                                <div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3">
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination pagination-lg justify-content-center">
                                            <li class="page-item">
                                                <a class="page-link" href="
                                                <?php if ($pageno <= 1) {
                                                    echo ("#");
                                                } else {
                                                    echo "?page=" . ($pageno - 1);
                                                } ?>
                                                " aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>

                                            <?php
                                            for ($x = 1; $x <= $number_of_pages; $x++) {
                                                if ($x == $pageno) {
                                                    ?>
                                                    <li class="page-item active">
                                                        <a class="page-link"
                                                            href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                                                    </li>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <li class="page-item">
                                                        <a class="page-link"
                                                            href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                                                    </li>
                                                    <?php
                                                }
                                            }
                                            ?>

                                          <li class="page-item">
                                                <a class="page-link" href="
                                                <?php if ($pageno >= $number_of_pages) {
                                                    echo ("#");
                                                } else {
                                                    echo "?page=" . ($pageno + 1);
                                                } ?>
                                                " aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        </ul>
                                        </ul>
                                    </nav>
                                </div>

                            </div>
                        </div>
                        <!-- product -->

                    </div>
                </div>
                <!-- body -->

                <?php include "footer.php"; ?>

            </div>
        </div>

        <script src="script.js"></script>
    </body>

    </html>
    <?php

} else {
    ?>

    <script>
        window.location = "index.php";
    </script>

    <?php
}

?>