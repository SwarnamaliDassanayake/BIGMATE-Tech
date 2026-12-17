<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice | bigmate</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/bigmateIcon.png" />
</head>

<body class="mt-2 bg-black">

    <div class="container-fluid">
        <div class="row">
            <?php 


include "header.php";
            
            include "connection.php";
            
            if (isset($_SESSION["user"])) {
                $mail = $_SESSION["user"]["email"];
                $orderid = $_GET["id"];

                ?>

                <div class="col-12">
                    <hr />
                </div>

                <div class="col-12 btn-toolbar justify-content-end">
                    <button class="btn btn-dark me-2" onclick="printInvoice();"><i class="bi bi-printer-fill"></i>
                        Print</button>
                    <button class="btn btn-danger me-2" onclick="exportAsPDF();"><i class="bi bi-filetype-pdf"></i> Export as
                        PDF</button>
                </div>

                <div class="col-12">
                    <hr />
                </div>

                <div class="col-12" id="page">
                    <div class="row">

                        <div class="col-6 text-start">
                            <div class="ms-5 invoiceHeaderImage"></div>
                        </div>

                        <div class="col-6">
                            <div class="row">
                                <div class="col-12 text-primary text-decoration-underline text-end">
                                    <h2>Bigmate Tech</h2>
                                </div>
                                <div class="col-12 fw-bold text-end">
                                    <span>Kings' Street, Matale, Sri Lanka</span><br />
                                    <span>+9471 619 2570</span><br />
                                    <span> contact.bigmate@gmail.com</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="border border-1 border-primary" />
                        </div>

                        <div class="col-12 mb-4">
                            <div class="row">

                                <?php

                                $address_rs = Database::search("SELECT * FROM `address` 
                                INNER JOIN country ON address.country_id=country.id  
                                WHERE `user_email`='" . $mail . "'");
                                $address_data = $address_rs->fetch_assoc();

                                ?>

                                <div class="col-6">
                                    <h5 class="fw-bold">INVOICE TO :</h5>
                                    <h2>
                                        <?php echo $_SESSION["user"]["first_name"] . " " . $_SESSION["user"]["last_name"]; ?>
                                    </h2>
                                    <br>
                                    <span> <?php echo $address_data["no"] ?> </span>
                                    <span>  <?php echo  $address_data["line1"]; ?> </span>
                                    <span>  <?php echo $address_data["line2"]; ?> </span>
                                    <span>   <?php echo $address_data["name"]; ?> </span>
                                    <span> <?php echo $address_data["postalcode"]; ?> </span>
     
                                    </span><br />
                                    <span>
                                        <?php echo $mail; ?>
                                    </span>
                                </div>

                                <?php

                                $invoice_rs = Database::search("SELECT * FROM `order` WHERE `id`='" . $order_id . "'");
                                $invoice_data = $invoice_rs->fetch_assoc();

                                ?>

                                <div class="col-6 text-end mt-4">
                                    <h1 class="text-primary">INVOICE
                                        <?php echo $invoice_data["id"]; ?>
                                    </h1>
                                    <span class="fw-bold">Data & Time of Invoice : </span>&nbsp;
                                    <span class="fw-bold">
                                        <?php echo $invoice_data["date"]; ?>
                                    </span>
                                </div>

                            </div>
                        </div>

                        <div class="col-12">
                            <table class="table text-break">
                                <thead>
                                    <tr class="border border-1 border-secondary">
                                        <th>#</th>
                                        <th>Order ID & Product</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Quantity</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="height: 72px;">
                                        <td class="bg-primary text-white fs-3">
                                            <?php echo $invoice_data["id"]; ?>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-primary text-decoration-underline p-2">
                                                <?php echo $order_id; ?>
                                            </span><br />
                                            <?php

                                            $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $invoice_data["product_id"] . "'");
                                            $product_data = $product_rs->fetch_assoc();

                                            ?>
                                            <span class="fw-bold text-primary fs-3 p-2">
                                                <?php echo $product_data["title"]; ?>
                                            </span>
                                        </td>
                                        <td class="fw-bold fs-6 text-end pt-3 bg-secondary text-white">Rs.
                                            <?php echo $product_data["price"]; ?> + <?php echo $product_data["service"]; ?> .00
                                        </td>
                                        <td class="fw-bold fs-6 text-end pt-3">
                                            <?php echo $invoice_data["quantity"]; ?>
                                        </td>
                                        <td class="fw-bold fs-6 text-end pt-3 bg-secondary text-white">Rs.
                                            <?php echo $invoice_data["total"]; ?> .00
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>

                                    <?php


                                    $delivery = 0;

                                    if ($address_data["country_id"] == 165) {
                                        $delivery = $product_data["country_in"];
                                    } else {
                                        $delivery = $product_data["country_out"];
                                    }

                                    $t = $invoice_data["total"];
                                    $g = $t - $delivery;

                                    ?>

                                    <tr>
                                        <td colspan="3" class="border-0"></td>
                                        <td class="fs-5 text-end fw-bold">SUBTOTAL</td>
                                        <td class="text-end">Rs.
                                            <?php echo $g; ?> .00
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="border-0"></td>
                                        <td class="fs-5 text-end fw-bold border-primary">Delivery Fee</td>
                                        <td class="text-end border-primary">Rs.
                                            <?php echo $delivery; ?> .00
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="border-0"></td>
                                        <td class="fs-5 text-end fw-bold border-primary text-primary">GRAND TOTAL</td>
                                        <td class="fs-5 text-end fw-bold border-primary text-primary">Rs.
                                            <?php echo $t; ?> .00
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="col-4 text-center" style="margin-top: -100px;">
                            <span class="fs-1 fw-bold text-success">Thank You !</span>
                        </div>

                        <div class="col-12 mt-3 mb-3 border-0 border-start border-5 border-primary rounded bg-dark">
                            <div class="row">
                                <div class="col-12 mt-3 mb-3">
                                    <label class="form-label fs-5 fw-bold">NOTICE : </label>
                                    <br />
                                    <label class="form-label fs-6 te">Purchased items can return befor 14 days of
                                        Delivery.</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="border border-1 border-primary" />
                        </div>

                        <div class="col-12 text-center mb-3">
                            <label class="form-label fs-5 text-black-50 fw-bold">
                                Invoice was created on a computer and is valid without the Signature and Seal.
                            </label>
                        </div>

                    </div>
                </div>

                <?php
            }

            ?>

            <?php include "footer.php"; ?>
        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>


</body>

</html>