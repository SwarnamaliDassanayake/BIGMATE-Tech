<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchasing History | Bigmate</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="resources/bigmateIcon.png" />
</head>
<body class="bg-black">
    <div class="container-fluid">
        <div class="row">
            <?php include "header.php";
            include "connection.php";
            if (isset($_SESSION["user"])) {
                $mail = $_SESSION["user"]["email"];
                $purchas_rs = Database::search("SELECT * FROM `order` WHERE `user_email`='" . $mail . "'");
                $purchas_num = $purchas_rs->num_rows;
                ?>
                <div class="col-12 text-center py-2">
                    <span class="fs-1 fw-bold text-primary">Purchasing History</span>
                </div>
                <?php
                if ($purchas_num == 0) {
                    ?>
                    <!-- empty view -->
                    <div class="col-12 text-center bg-dark rounded">
                        <div class="row">
                            <div class="col-12 mx-auto mb-3 mt-4">
                                <img src="resources/purchases.png" class="col-6 col-md-3 rounded mx-auto d-block py-2">
                                <span class="fs-1 fw-bold text-light d-block mb-2">
                                    You have not purchased any item yet...
                                </span>
                            </div>
                            <div class="offset-md-4 col-11 mx-auto col-md-4 mb-4 d-grid">
                                <a href="home.php" class="btn btn-outline-info fs-3 fw-bold">
                                    Start Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- empty view -->
                    <?php
                } else {
                    ?>
                    <!-- Have Product -->
                    <div class="col-12 bg-dark">
                        <div class="row">
                            <div class="col-11 mx-auto d-none d-md-block mt-2">
                                <div class="row">
                                    <div class="col-3 bg-dark">
                                        <label class="form-label fw-bold">Order Details</label>
                                    </div>
                                    <div class="col-1 bg-dark text-end">
                                        <label class="form-label fw-bold">Quantity</label>
                                    </div>
                                    <div class="col-2 bg-dark text-end">
                                        <label class="form-label fw-bold">Amount</label>
                                    </div>
                                    <div class="col-3 bg-dark text-end">
                                        <label class="form-label fw-bold">Purchased Date & Time</label>
                                    </div>
                                    <div class="col-3 bg-dark text-center">
                                        <button class="btn btn-danger rounded " onclick="deletePurchases();">Delete All</button>
                                    </div>
                                    <div class="col-12">
                                        <hr />
                                    </div>
                                </div>
                            </div>
                            <?php
                            for ($x = 0; $x < $purchas_num; $x++) {
                                $purchas_data = $purchas_rs->fetch_assoc();
                                ?>
                                <div class="col-11 mx-auto d-block text-break mt-2">
                                    <div class="row">
                                        <div class="col-12 col-md-3 bg-primary">
                                            <div class="row">
                                                <div class="card  bg-primary my-3 " style="max-width:540px; border:none;">
                                                    <div class="row g-0">
                                                        <div class="col-md-4">
                                                            <?php
                                                            $details_rs = Database::search("SELECT * FROM `product` INNER JOIN `product_img` ON 
                                                        product.id=product_img.product_id INNER JOIN `user` ON product.user_email=user.email 
                                                        WHERE `product_id`='" . $purchas_data["product_id"] . "'");
                                                            $product_data = $details_rs->fetch_assoc();
                                                            ?>
                                                            <img src="<?php echo $product_data["path"]; ?>"
                                                                class="img-thumbnail rounded-start mt-3" />
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="card-body">
                                                                <h5 class="card-title"><?php echo $product_data["title"]; ?></h5>
                                                                <p class="card-text"><b>Developed By : </b>
                                                                    <?php echo $product_data["user_email"]; ?>
                                                                </p>
                                                                <p class="card-text"><b>Estimated Price : </b>$
                                                                    <?php echo $product_data["price"]; ?> .00
                                                                </p>
                                                                <button class="btn btn-sm btn-warning">Accept Payment</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-1 text-center text-md-end bg-info ">
                                            <label class="form-label fs-4 py-5"><?php echo $purchas_data["quantity"]; ?></label>
                                        </div>
                                        <div class="col-12 col-md-2 text-center text-md-end bg-primary">
                                            <label class="form-label fs-5 py-5 text-white">$ <?php echo $purchas_data["total"]; ?>
                                                .00</label>
                                        </div>
                                        <div class="col-12 col-md-3 text-center text-md-end bg-info">
                                            <label class="form-label fs-5 px-3 py-5"><?php echo $purchas_data["date"]; ?></label>
                                        </div>
                                        <div class="col-12 col-md-3 ">
                                            <div class="row">
                                                <div class="col-6 d-grid">
                                                    <button
                                                        class="btn btn-secondary rounded border border-1 border-primary mt-5 fs-5"
                                                        onclick="addFeedback(<?php echo $purchas_data['product_id']; ?>);">
                                                        <i class="bi bi-info-circle-fill"></i> Feedback
                                                    </button>
                                                </div>
                                                <div class="col-6 d-grid">
                                                    <button class="btn btn-danger rounded mt-5 fs-5"
                                                        onclick="deleteOrder(<?php echo $purchas_data['id']; ?>);">
                                                        <i class="bi bi-trash3-fill"></i> Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 ">
                                            <hr />
                                        </div>
                                    </div>
                                </div>
                                <?php  }  ?>
                            <div class="col-12 d-block d-md-none b-3">
                                <div class="row">
                                    <div class="offset-md-10 col-12 col-md-2 d-grid">
                                        <button class="btn btn-danger rounded mt-5 fs-5">
                                            <i class="bi bi-trash3-fill"></i> Delete All
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- model -->
                            <div class="modal" tabindex="-1" id="feedbackmodal<?php echo $purchas_data['product_id']; ?>">
                                <div class="modal-dialog"   >
                                    <div class="modal-content " style="background-color:#010152;">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Add New Feedback</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close" style="background-color: red;"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="col-12">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-3">
                                                                <label class="form-label fw-bold">Type</label>
                                                            </div>
                                                            <div class="col-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="type"
                                                                        id="type1" />
                                                                    <label class="form-check-label text-success fw-bold bi bi-emoji-smile fs-3"
                                                                        for="type1">
                                                                       
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="type"
                                                                        id="type2" checked />
                                                                    <label class="form-check-label text-warning fw-bold bi bi-emoji-expressionless fs-3"
                                                                        for="type2">
                                                                       
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="type"
                                                                        id="type3" />
                                                                    <label class="form-check-label text-danger fw-bold bi bi-emoji-angry fs-3"
                                                                        for="type3">
                                                                        
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-3">
                                                                <label class="form-label fw-bold">User's Email</label>
                                                            </div>
                                                            <div class="col-9">
                                                                <input type="text" class="form-control" disabled id="mail"
                                                                    value="<?php echo $mail; ?>" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mt-2">
                                                        <div class="row">
                                                            <div class="col-3">
                                                                <label class="form-label fw-bold">Feedback</label>
                                                            </div>
                                                            <div class="col-9">
                                                                <textarea class="form-control" cols="50" rows="8"
                                                                    id="feed"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-success"
                                                onclick="saveFeedback(<?php echo $purchas_data['product_id']; ?>);">Save
                                                Feedback</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- model -->
                        </div>
                    </div>
                    <!-- Have Product -->
                    <?php }   }  ?>
            <?php include "footer.php"; ?>
        </div>
    </div>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script>
        var feedback;
        function addFeedback(id) {
            var feedbackModal = document.getElementById("feedbackmodal" + id);
            feedback = new bootstrap.Modal(feedbackModal);
            feedback.show();
        }
    </script>
</body>
</html>