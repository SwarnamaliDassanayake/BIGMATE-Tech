<?php

include "connection.php";

if (isset($_GET["f"]) && isset($_GET["t"])) {

    $from = $_GET["f"];
    $to = $_GET["t"];

    $invoice_rs = Database::search("SELECT * FROM `invoice`");
    $invoice_num = $invoice_rs->num_rows;



    for ($x = 0; $x < $invoice_num; $x++) {
        $invoice_data = $invoice_rs->fetch_assoc();


        //order
        $order_rs = Database::search("SELECT * FROM `invoice`
      INNER  JOIN  `order` ON invoice.order_id=order.id
      WHERE `order_id`='" . $invoice_data["order_id"] . "'");
        $order_data = $order_rs->fetch_assoc();

        //product
        $order_rs = Database::search("SELECT * FROM `order`
          INNER  JOIN  `product` ON order.product_id=product.id
          WHERE `product_id`='" . $order_data["product_id"] . "'");
        $order_data = $order_rs->fetch_assoc();

        // pay
        $pay_rs = Database::search("SELECT`method` FROM `payment_method` WHERE `id`='" . $order_data["payment_method_id"] . "'");
        $pay_data = $pay_rs->fetch_assoc();

        $sold_date = $order_data["date"];
        $date = explode(" ", $sold_date);

        $d = $date[0];
        $t = $date[1];

        if (!empty($from) && empty($to)) {
            if ($from <= $d) {
                ?>

                <div class="row">

                    <div class="col-2 bg-secondary text-end">
                        <label class="form-label fs-5 fw-bold text-white mt-1 mb-1">
                            <?php echo $invoice_data["id"]; ?>
                        </label>
                    </div>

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
                        <label class="form-label fs-5 fw-bold text-white mt-1 mb-1"><?php echo $order_data["quantity"]; ?></label>
                    </div>
                    <div class="col-1 bg-primary text-ceter d-block">
                        <?php
                        if ($invoice_data["invoice_status_id"] == 0) {
                            ?>
                            <button class="btn btn-success btn-sm fw-bold mt-1 mb-1 bi bi-check" id="btn<?php echo $invoice_data["id"]; ?>"
                                onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');">
                            </button>
                            <?php
                        } else if ($invoice_data["invoice_status_id"] == 1) {
                            ?>
                                <button class="btn btn-warning fw-bold btn-sm mt-1 mb-1 bi bi-box"
                                    onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');"></button>
                            <?php
                        } else if ($invoice_data["invoice_status_id"] == 2) {
                            ?>
                                    <button class="btn btn-info fw-bold mt-1 mb-1 btn-sm bi bi-airplane " id="btn<?php echo $invoice_data["id"]; ?>"
                                        onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');"></button>
                            <?php
                        } else if ($invoice_data["invoice_status_id"] == 3) {
                            ?>
                                        <button class="btn btn-success fw-bold mt-1 mb-1 btn-sm bi bi-check-all"
                                            id="btn<?php echo $invoice_data["id"]; ?>"
                                            onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');"></button>
                            <?php

                        }
                        ?>

                    </div>

                </div>

                <?php
            }
        } else if (empty($from) && !empty($to)) {
            if ($to >= $d) {
                ?>

                    <div class="row">

                        <div class="col-2 bg-secondary text-end">
                            <label class="form-label fs-5 fw-bold text-white mt-1 mb-1">
                            <?php echo $invoice_data["id"]; ?>
                            </label>
                        </div>
                       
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
                            <label class="form-label fs-5 fw-bold text-white mt-1 mb-1"><?php echo $order_data["quantity"]; ?></label>
                        </div>
                        <div class="col-1 bg-primary text-ceter d-block">
                            <?php
                            if ($invoice_data["invoice_status_id"] == 0) {
                                ?>
                                <button class="btn btn-success btn-sm fw-bold mt-1 mb-1 bi bi-check" id="btn<?php echo $invoice_data["id"]; ?>"
                                    onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');">
                                </button>
                            <?php
                            } else if ($invoice_data["invoice_status_id"] == 1) {
                                ?>
                                    <button class="btn btn-warning fw-bold btn-sm mt-1 mb-1 bi bi-box"
                                        onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');"></button>
                            <?php
                            } else if ($invoice_data["invoice_status_id"] == 2) {
                                ?>
                                        <button class="btn btn-info fw-bold mt-1 mb-1 btn-sm bi bi-airplane " id="btn<?php echo $invoice_data["id"]; ?>"
                                            onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');"></button>
                            <?php
                            } else if ($invoice_data["invoice_status_id"] == 3) {
                                ?>
                                            <button class="btn btn-success fw-bold mt-1 mb-1 btn-sm bi bi-check-all"
                                                id="btn<?php echo $invoice_data["id"]; ?>"
                                                onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');"></button>
                            <?php

                            }
                            ?>

                        </div>

                    </div>

                <?php
            }
        } else if (!empty($from) && !empty($to)) {
            if ($from <= $d && $to >= $d) {
                ?>


                        <div class="row">

                            <div class="col-2 bg-secondary text-end">
                                <label class="form-label fs-5 fw-bold text-white mt-1 mb-1">
                            <?php echo $invoice_data["id"]; ?>
                                </label>
                            </div>
                      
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
                                <label class="form-label fs-5 fw-bold text-white mt-1 mb-1"><?php echo $order_data["quantity"]; ?></label>
                            </div>
                            <div class="col-1 bg-primary text-ceter d-block">
                            <?php
                            if ($invoice_data["invoice_status_id"] == 0) {
                                ?>
                                    <button class="btn btn-success btn-sm fw-bold mt-1 mb-1 bi bi-check" id="btn<?php echo $invoice_data["id"]; ?>"
                                        onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');">
                                    </button>
                            <?php
                            } else if ($invoice_data["invoice_status_id"] == 1) {
                                ?>
                                        <button class="btn btn-warning fw-bold btn-sm mt-1 mb-1 bi bi-box"
                                            onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');"></button>
                            <?php
                            } else if ($invoice_data["invoice_status_id"] == 2) {
                                ?>
                                            <button class="btn btn-info fw-bold mt-1 mb-1 btn-sm bi bi-airplane " id="btn<?php echo $invoice_data["id"]; ?>"
                                                onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');"></button>
                            <?php
                            } else if ($invoice_data["invoice_status_id"] == 3) {
                                ?>
                                                <button class="btn btn-success fw-bold mt-1 mb-1 btn-sm bi bi-check-all"
                                                    id="btn<?php echo $invoice_data["id"]; ?>"
                                                    onclick="changeInvoiceStatus('<?php echo $invoice_data['id']; ?>');"></button>
                            <?php

                            }
                            ?>

                            </div>

                        </div>

                <?php
            }
        }
    }
}

?>