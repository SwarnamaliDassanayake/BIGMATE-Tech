<?php
session_start();

include "connection.php";

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Selling History | Developer | Bigmate</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/bigmateIcon.png" />
</head>

<body class="bg-black">

    <div class="container-fluid">
        <div class="row">

            <!-- header -->
            <div class="col-12 text-start text-md-center" style="background-color:#010152;">
                <label class="form-label text-light fw-bold fs-1 col-10 col-md-11 ">Selling History</label>
                <a class="col-2 col-md-1 col-md-3 ms-5 ms-md-0 mt-1" href="developerHome.php"><i
                        class="bi bi-speedometer2 h1"></i></a>
            </div>
            <!-- header -->


            <div class="col-12 bg-dark mt-3 mb-3">
                <div class="row">
                    <div class="col-12 col-lg-3 mt-3 mb-3">
                        <label class="form-label fs-5">Search by Invoice ID : </label>
                        <input type="text" class="form-control fs-5" id="searchtxt" onkeyup="searchInvoice();" />
                    </div>
                    <div class="col-12 col-lg-2 mt-3 mb-3"></div>
                    <div class="col-12 col-lg-3 mt-3 mb-3">
                        <label class="form-label fs-5">From Date : </label>
                        <input type="date" class="form-control fs-5" id="from" />
                    </div>
                    <div class="col-12 col-lg-3 mt-3 mb-3">
                        <label class="form-label fs-5">To Date : </label>
                        <input type="date" class="form-control fs-5" id="to" />
                    </div>
                    <div class="col-12 col-lg-1 mt-3 mb-3 d-grid">
                        <button class="btn btn-primary fs-5 fw-bold" onclick="findsellings();">Find</button>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row">

                    <div class="col-2 bg-secondary text-center">
                        <label class="form-label fs-5 fw-bold text-white">Invoice</label>
                    </div>
                    <div class="col-3 bg-primary text-center">
                        <label class="form-label fs-5 fw-bold text-black">Product</label>
                    </div>
                    <div class="col-3 bg-secondary text-center">
                        <label class="form-label fs-5 fw-bold text-white">Buyer</label>
                    </div>
                    <div class="col-2 bg-primary text-center">
                        <label class="form-label fs-5 fw-bold text-black">Amount</label>
                    </div>
                    <div class="col-1 bg-secondary text-center">
                        <label class="form-label fs-5 fw-bold text-white">Quantity</label>
                    </div>
                    <div class="col-1 bg-primary"></div>

                </div>
            </div>

            <div class="col-12 mt-2 text-break" id="viewArea">

                <?php

                if (isset($_SESSION["user"])) {
                    $email = $_SESSION["user"]["email"];

                    $query = "SELECT * FROM `invoice` WHERE `user_email`='" . $email . "'";
                    $pageno;

                    if (isset($_GET["page"])) {
                        $pageno = $_GET["page"];
                    } else {
                        $pageno = 1;
                    }

                    $invoice_rs = Database::search($query);
                    $invoice_num = $invoice_rs->num_rows;

                    $results_per_page = 10;
                    $number_of_pages = ceil($invoice_num / $results_per_page);

                    $page_results = ($pageno - 1) * $results_per_page; // 0 , 20 , 40
                    $selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

                    $selected_num = $selected_rs->num_rows;

                    for ($x = 0; $x < $selected_num; $x++) {
                        $selected_data = $selected_rs->fetch_assoc();
                        ?>

                        <div class="row ">

                            <div class="col-2 bg-secondary text-center">
                                <label class="form-label fs-5 fw-bold text-white mt-1 mb-1">
                                    <?php echo $selected_data["id"]; ?>
                                </label>
                            </div>
                            <?php

                            //order
                            $order_rs = Database::search("SELECT * FROM `invoice`
                            INNER  JOIN  `order` ON invoice.order_id=order.id
                            WHERE `order_id`='" . $selected_data["order_id"] . "'");
                            $order_data = $order_rs->fetch_assoc();

                            //product
                            $order_rs = Database::search("SELECT * FROM `order`
                             INNER  JOIN  `product` ON order.product_id=product.id
                             WHERE `product_id`='" . $order_data["product_id"] . "'");
                            $order_data = $order_rs->fetch_assoc();

                            // pay
                            $pay_rs = Database::search("SELECT`method` FROM `payment_method` WHERE `id`='" . $order_data["payment_method_id"] . "'");
                            $pay_data = $pay_rs->fetch_assoc();


                            ?>
                            <div class="col-3 bg-primary text-center">
                                <label class="form-label fs-5 fw-bold text-black mt-1 mb-1">
                                    <?php echo $order_data["title"]; ?>
                                </label>
                            </div>

                            <div class="col-3 bg-secondary text-center">
                                <label class="form-label fs-5 fw-bold text-white mt-1 mb-1">
                                    <?php echo $order_data["user_email"]; ?>
                                </label>
                            </div>
                            <div class="col-2 bg-primary text-center">
                                <label class="form-label fs-5 fw-bold text-black mt-1 mb-1">
                                    Rs. <?php echo $order_data["total"]; ?> .00
                                </label>
                                <span class="text-warning fs-6 fst-italic">( <?php echo $pay_data["method"]; ?> )</span>
                            </div>
                            <div class="col-1 bg-secondary text-center">
                                <label
                                    class="form-label fs-5 fw-bold text-white mt-1 mb-1"><?php echo $order_data["quantity"]; ?></label>
                            </div>
                            <div class="col-1 bg-primary text-ceter d-block">
                                <?php
                                if ($selected_data["invoice_status_id"] == 0) {
                                    ?>
                                    <button class="btn btn-success btn-sm fw-bold mt-1 mb-1 bi bi-check"
                                        id="btn<?php echo $selected_data["id"]; ?>"
                                        onclick="changeInvoiceStatus('<?php echo $selected_data['id']; ?>');">
                                    </button>
                                    <?php
                                } else if ($selected_data["invoice_status_id"] == 1) {
                                    ?>
                                        <button class="btn btn-warning fw-bold btn-sm mt-1 mb-1 bi bi-box"
                                            onclick="changeInvoiceStatus('<?php echo $selected_data['id']; ?>');"></button>
                                    <?php
                                } else if ($selected_data["invoice_status_id"] == 2) {
                                    ?>
                                            <button class="btn btn-info fw-bold mt-1 mb-1 btn-sm bi bi-airplane "
                                                id="btn<?php echo $selected_data["id"]; ?>"
                                                onclick="changeInvoiceStatus('<?php echo $selected_data['id']; ?>');"></button>
                                    <?php
                                } else if ($selected_data["invoice_status_id"] == 3) {
                                    ?>
                                                <button class="btn btn-success fw-bold mt-1 mb-1 btn-sm bi bi-check-all"
                                                    id="btn<?php echo $selected_data["id"]; ?>"
                                                    onclick="changeInvoiceStatus('<?php echo $selected_data['id']; ?>');"></button>
                                    <?php

                                }
                                ?>

                            </div>

                        </div>

                        <?php
                    }
                    ?>

                    <!--  -->
                    <div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3 mt-3">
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

                <?php } ?>
            </div>

            <?php include "footer.php"; ?>
            
        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>