<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products | Developer | Bigmate</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/bigmateIcon.png" />

</head>

<body class="bg-black">

    <div class="container-fluid text-break">
        <div class="row">

              <!-- header -->
              <div class="col-12 text-start text-md-center" style="background-color:#010152;">
                        <label class="form-label text-light fw-bold fs-1 col-10 col-md-11 ">Manage All Products</label>
                        <a class="col-2 col-md-1 col-md-3 ms-5 ms-md-0 mt-1" href="developerHome.php"><i
                                class="bi bi-speedometer2 h1"></i></a>
                    </div>
                <!-- header -->


            <div class="col-12 mt-3">
                <div class="row">
                    <div class="offset-0 offset-md-3 col-12 col-md-6 mb-3">
                        <div class="row">
                            <div class="col-md-9 col-8">
                                <input type="text" class="form-control" />
                            </div>
                            <div class="col-md-3 col-4 d-grid">
                                <button class="btn btn-warning">Search Product</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-3 mb-3">
                <div class="row">
                    <div class="col-1 col-md-1 bg-primary py-2 text-end">
                        <span class="fs-4 fw-bold text-white">#</span>
                    </div>
                    <div class="col-2 d-none d-md-block bg-dark py-2">
                        <span class="fs-4 fw-bold">Product Image</span>
                    </div>
                    <div class="col-3 col-md-2 bg-primary py-2">
                        <span class="fs-4 fw-bold text-white">Title</span>
                    </div>
                    <div class="col-4 col-md-2 d-md-block bg-dark py-2">
                        <span class="fs-4 fw-bold">Estimated Price</span>
                    </div>
                    <div class="col-2 d-md-block bg-primary py-2">
                        <span class="fs-4 fw-bold text-white">Service Price</span>
                    </div>
                    <div class="col-2 d-none d-md-block bg-dark py-2">
                        <span class="fs-4 fw-bold">Registered Date</span>
                    </div>
                    <div class="col-2 col-md-1 bg-black"></div>
                </div>
            </div>

            <?php
            include "connection.php";

            $query = "SELECT * FROM `product`";
            $pageno;

            if (isset($_GET["page"])) {
                $pageno = $_GET["page"];
            } else {
                $pageno = 1;
            }

            $product_rs = Database::search($query);
            $product_num = $product_rs->num_rows;

            $results_per_page = 20;
            $number_of_pages = ceil($product_num / $results_per_page);

            $page_results = ($pageno - 1) * $results_per_page; // 0 , 20 , 40
            $selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

            $selected_num = $selected_rs->num_rows;

            for ($x = 0; $x < $selected_num; $x++) {
                $selected_data = $selected_rs->fetch_assoc();
                ?>

                <div class="col-12 mt-3 mb-3">
                    <div class="row">
                        <div class="col-1 col-md-1 bg-primary py-2 text-end">
                            <span class="fs-4 fw-bold text-white"><?php echo $selected_data["id"]; ?></span>
                        </div>
                        <div class="col-2 d-none d-md-block bg-dark py-2"
                            onmouseenter="viewProductModal('<?php echo $selected_data['id']; ?>');">
                            <?php
                            $image_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $selected_data["id"] . "'");
                            $image_num = $image_rs->num_rows;

                            if ($image_num == 0) {
                                ?>
                                <img src="resources/empty.svg" style="height: 40px;margin-left: 80px;" />
                                <?php
                            } else {
                                $image_data = $image_rs->fetch_assoc();
                                ?>
                                <img src="<?php echo $image_data["path"]; ?>" style="height: 40px;margin-left: 80px;" />
                                <?php
                            }
                            ?>

                        </div>
                        <div class="col-3 col-md-2 bg-primary py-2">
                            <span class="fs-5 fw-bold text-white"><?php echo $selected_data["title"]; ?>
                                (<?php echo $selected_data["version"]; ?>)</span>
                        </div>
                        <div class="col-4 col-md-2 d-md-block bg-dark py-2">
                            <span class="fs-4 fw-bold">Rs. <?php echo $selected_data["price"]; ?> .00</span>
                        </div>
                        <div class="col-2 d-md-block bg-primary py-2">
                            <span class="fs-4 fw-bold text-white"><?php echo $selected_data["service_charge"]; ?></span>
                        </div>
                        <div class="col-2 d-none d-md-block bg-dark py-2">
                            <span class="fs-5 fw-bold"><?php echo $selected_data["released_date"]; ?></span>
                        </div>
                        <div class="col-2 col-md-1 bg-black py-2 d-grid">
                            <a href='<?php echo "productView.php?id=" . ($selected_data["id"]); ?>'
                                class="btn btn-success">View</a>
                            <button id="<?php echo $selected_data['id']; ?>"
                                onclick="removeProduct('<?php echo $selected_data['id']; ?>');"
                                class="btn btn-danger bi bi-trash mt-2"></button>
                        </div>
                    </div>
                </div>

                <?php
            }

            ?>

            <!--  -->
            <div class="offset-2 offset-md-3 col-8 col-md-6 text-center mb-3">
                <nav aria-label="Page navigation example">
                    <ul class="pagination pagination-md justify-content-center">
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
                                    <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                                </li>
                                <?php
                            } else {
                                ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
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
                </nav>
            </div>
            <!--  -->

            
            <?php require "footer.php"; ?>


        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>

</body>

</html>