<?php
session_start();
include "connection.php";
if (isset($_SESSION["user"])) {
    $email = $_SESSION["user"]["email"];
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="refresh" content="10">
        <title>Developer Account | Bigmate</title>
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />
        <link rel="icon" href="resources/bigmateIcon.png" />
        <style>
            .first-place {
                height: 90px;
                background-image: url("resources/first.png");
                background-position: center;
                background-size: contain;
                background-repeat: no-repeat;
            }
        </style>
    </head>
    <body class="main-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-2" style="background-color:#010152;">
                    <div class="row">
                        <div class="col-12 align-items-center h-100  ">
                            <div class="row g-1 text-center ">
                                <div class="col-12">
                                    <div class="row mt-3 mb-1">
                                        <div class="col-2 col-md-12 text-center ">
                                            <?php
                                            $profile_img_rs = Database::search("SELECT * FROM `profile_img` WHERE `user_email`='" . $email . "'");
                                            $profile_img_num = $profile_img_rs->num_rows;

                                            if ($profile_img_num == 1) {
                                                $profile_img_data = $profile_img_rs->fetch_assoc();
                                                ?>
                                                <img src="<?php echo $profile_img_data["path"]; ?>" width="60px" height="60px"
                                                    class="rounded-circle mt-2" />
                                                <?php
                                            } else {
                                                ?>
                                                <img src="resources/new_user.svg" width="90px" height="90px"
                                                    class="rounded-circle mt-2" />
                                                <?php
                                            }
                                            ?>
                                        </div>
                                        <div class="col-7 col-md-12 mt-2">
                                            <div class="row text-start text-md-center ">
                                                <div class="col-12 mt-2">
                                                    <span class="text-white fw-bold">
                                                        <?php echo $_SESSION["user"]["first_name"] . " " . $_SESSION["user"]["last_name"]; ?>
                                                    </span>
                                                </div>
                                                <div class="col-12">
                                                    <span class="text-warning fw-bold"><?php echo $email; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-3 text-end mt-4">
                                            <button class="navbar-toggler d-md-none btn-light" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#navbarNav"
                                                aria-controls="navbarNav" aria-expanded="false"
                                                aria-label="Toggle navigation" style="background-color: none;">
                                                <span class="navbar-toggler-icon mx-4"><i
                                                        class="bi bi-caret-down-fill text-light fs-1"></i></span>
                                            </button>
                                        </div>
                                        <div class="col-12">
                                            <hr class="border border-1 border-white d-none d-md-block" />
                                        </div>
                                        <div class="col-12 d-block text">
                                            <nav class="navbar navbar-collapse navbar-expand-md">
                                                <div class="navbar-collapse collapse d-md-block " id="navbarNav">
                                                    <nav class="nav flex-column col-12">
                                                        <div class="nav flex-column nav-pills me-3 mt-3" role="tablist"
                                                            aria-orientation="vertical">

                                                            <a class="nav-link active fs-4 bg-success" aria-current="page"
                                                                href="developerHome.php">Dashboard</a>
                                                            <a class="nav-link fs-4 text-light" href="myProducts.php">My
                                                                Products</a>
                                                            <a class="nav-link fs-4 text-light" href="addProduct.php">Add
                                                                Product</a>
                                                            <a class="nav-link fs-4 text-light"
                                                                href="sellingHistory.php">Selling History</a>
                                                        </div>
                                                        <br><br class="d-none d-md-block">
                                                        <hr class="border border-1 border-white" />
                                                        <br class="d-none d-md-block"><br class="d-none d-md-block">
                                                        <?php
                                                        //product count
                                                        $product_rs = Database::search("SELECT COUNT(*) AS product_count FROM `product`");
                                                        $product_data = $product_rs->fetch_assoc();
                                                        //user count
                                                        $user_rs = Database::search("SELECT COUNT(*) AS user_count FROM `user`");
                                                        $user_data = $user_rs->fetch_assoc();
                                                        //developer count
                                                        $developer_rs = Database::search("SELECT COUNT(*) AS developer_count FROM `developer`");
                                                        $developer_data = $developer_rs->fetch_assoc();
                                                        ?>
                                                        <div class="card col-6 col-md-12 d-grid offset-3 offset-md-0"
                                                            style="background-color: #e4e4e4;">
                                                            <br>
                                                            <div class="col-12 mt-2">
                                                                <label
                                                                    class="form-label fs-6 fw-bold text-dark col-md-12">Total
                                                                    Users: &nbsp;</label>
                                                                <label
                                                                    class="form-label fs-6 fw-bold text-success col-md-12  fst-italic"><?php echo $user_data["user_count"]; ?></label>
                                                            </div>
                                                            <br>
                                                            <div class="col-12 mt-2">
                                                                <label
                                                                    class="form-label fs-6 fw-bold text-dark col-md-12">Total
                                                                    Developers: &nbsp;</label>
                                                                <label
                                                                    class="form-label fs-6 fw-bold text-success col-md-12  fst-italic"><?php echo $developer_data["developer_count"]; ?></label>
                                                            </div>
                                                            <br>
                                                            <div class="col-12 mt-2">
                                                                <label
                                                                    class="form-label fs-6 fw-bold text-dark col-md-12">Total
                                                                    Products: &nbsp;</label>
                                                                <label
                                                                    class="form-label fs-6 fw-bold text-success col-md-12 fst-italic"><?php echo $product_data["product_count"]; ?></label>
                                                            </div>
                                                            <br>
                                                        </div>
                                                        <br class="d-none d-md-block"><br class="d-none d-md-block">
                                                        <a href="index.php">
                                                            <hr class="border border-1 border-white" />
                                                            <label class="form-label fs-6 fw-bold text-white">Log
                                                                Out</label>
                                                            <hr class="border border-1 border-white" />
                                                        </a>
                                                    </nav>
                                                </div>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-10">
                    <div class="row">
                        <div class="text-white fw-bold mb-1 mt-3 d-flex">
                            <div class=" fw-bold mb-1 mt-3" style="color:#eeeeee;">
                                <h1 class="fw-bold">Dashboard</h1>
                            </div>
                            <div class=" fst-italic fw-bold mb-1 mt-3  offset-5  offset-md-8" style="color:#8080c0;">
                                <h5 class="fw-bold " id="date">date</h5>
                                <h5 class="fw-bold text-end" id="time">time</h5>
                            </div>
                        </div>
                        <div class="col-12">
                            <hr />
                        </div>
                        <div class="col-12">
                            <div class="row g-1">
                                <div class="col-6 col-md-4 px-1 shadow">
                                    <div class="row g-1">
                                        <div class="col-12 bg-primary text-white text-center rounded"
                                            style="height: 100px;">
                                            <br />
                                            <span class="fs-4 fw-bold">Daily Earnings</span>
                                            <?php
                                            $today = date("Y-m-d");
                                            $thismonth = date("m");
                                            $thisyear = date("Y");
                                            $a = "0";
                                            $b = "0";
                                            $c = "0";
                                            $e = "0";
                                            $f = "0";
                                            $invoice_rs = Database::search("SELECT * FROM `order`  ");
                                            $invoice_num = $invoice_rs->num_rows;
                                            for ($x = 0; $x < $invoice_num; $x++) {
                                                $invoice_data = $invoice_rs->fetch_assoc();
                                                //product data
                                                $f = $f + $invoice_data["quantity"];
                                                $d = $invoice_data["date"];
                                                $splitDate = explode(" ", $d); //separate the date from time
                                                $pdate = $splitDate["0"]; //sold date
                                                if ($pdate == $today) {
                                                    $a = $a + $invoice_data["total"];
                                                    $c = $c + $invoice_data["quantity"];
                                                }
                                                $splitMonth = explode("-", $pdate); //separate date as year,month & day
                                                $pyear = $splitMonth["0"]; //year
                                                $pmonth = $splitMonth["1"]; //month
                                                if ($pyear == $thisyear) {
                                                    if ($pmonth == $thismonth) {
                                                        $b = $b + $invoice_data["total"];
                                                        $e = $e + $invoice_data["quantity"];
                                                    }
                                                }
                                            }
                                            ?>
                                            <br />
                                            <span class="fs-5">$
                                                <?php echo $a; ?> .00
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4 px-1">
                                    <div class="row g-1">
                                        <div class="col-12 bg-white text-black text-center rounded" style="height: 100px;">
                                            <br />
                                            <span class="fs-4 fw-bold text-black">Monthly Earnings</span>
                                            <br />
                                            <span class="fs-5 text-black">$
                                                <?php echo $b; ?> .00
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4 px-1">
                                    <div class="row g-1">
                                        <div class="col-12 bg-dark text-white text-center rounded" style="height: 100px;">
                                            <br />
                                            <span class="fs-4 fw-bold">Today Sellings</span>
                                            <br />
                                            <span class="fs-5">
                                                <?php echo $c; ?> Items
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4 px-1">
                                    <div class="row g-1">
                                        <div class="col-12 bg-secondary text-white text-center rounded"
                                            style="height: 100px;">
                                            <br />
                                            <span class="fs-4 fw-bold">Monthly Sellings</span>
                                            <br />
                                            <span class="fs-5">
                                                <?php echo $e; ?> Items
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4 px-1">
                                    <div class="row g-1">
                                        <div class="col-12 bg-success  text-center rounded" style="height: 100px;">
                                            <br />
                                            <span class="fs-4 fw-bold">Total Sellings</span>
                                            <br />
                                            <span class="fs-5">
                                                <?php echo $f; ?> Items
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4 px-1 shadow">
                                    <div class="row g-1">
                                        <div class="col-12 bg-danger text-white text-center rounded" style="height: 100px;">
                                            <br />
                                            <span class="fs-4 fw-bold">Total Engagements</span>
                                            <br />
                                            <?php
                                            $user_rs = Database::search("SELECT * FROM `user`");
                                            $user_num = $user_rs->num_rows;
                                            ?>
                                            <span class="fs-5">
                                                <?php echo $user_num; ?> Members
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <hr />
                        </div>
                        <div class="col-12 bg-dark">
                            <div class="row">
                                <div class="col-12 col-md-2 text-center my-3">
                                    <label class="form-label fs-4 fw-bold text-white">Total Active Time</label>
                                </div>
                                <div class="col-12 col-md-10 text-center my-3">
                                    <?php
                                    $start_date = new DateTime("2023-12-15 19:00:00");
                                    $tdate = new DateTime();
                                    $tz = new DateTimeZone("Asia/Colombo");
                                    $tdate->setTimezone($tz);
                                    $end_date = new DateTime($tdate->format("Y-m-d H:i:s"));
                                    $difference = $end_date->diff($start_date);
                                    ?>
                                    <label class="form-label fs-4 fw-bold text-warning">
                                        <?php
                                        echo $difference->format('%Y') . " Years " . $difference->format('%m') . " Months " .
                                            $difference->format('%d') . " Days " . $difference->format('%H') . " Hours " .
                                            $difference->format('%i') . " Minutes ";
                                        ?>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="offset-1 col-10 col-md-4 my-3 rounded bg-dark">
                            <div class="row g-1">
                                <div class="col-12 text-center">
                                    <label class="form-label fs-4 fw-bold text-decoration-underline">Mostly Sold
                                        Item</label>
                                </div>
                                <?php
                                $freq_rs = Database::search("SELECT `product_id`,COUNT(`product_id`) AS `value_occurence` FROM `order` 
                                WHERE `date` LIKE '%" . $today . "%' GROUP BY `product_id` ORDER BY `value_occurence` DESC LIMIT 1");
                                $freq_num = $freq_rs->num_rows;
                                if ($freq_num > 0) {
                                    $freq_data = $freq_rs->fetch_assoc();
                                    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $freq_data["product_id"] . "'");
                                    $product_data = $product_rs->fetch_assoc();
                                    $image_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $freq_data["product_id"] . "'");
                                    $image_data = $image_rs->fetch_assoc();
                                    $qty_rs = Database::search("SELECT SUM(`quantity`) AS `quantity_total` FROM `order` WHERE 
                                    `product_id`='" . $freq_data["product_id"] . "' AND `date` LIKE '%" . $today . "%'");
                                    $qty_data = $qty_rs->fetch_assoc();
                                    ?>
                                    <div class="col-12 text-center shadow">
                                        <img src="<?php echo $image_data["path"]; ?>" class="img-fluid rounded-top"
                                            style="height: 250px;" />
                                    </div>
                                    <div class="col-12 text-center my-3">
                                        <span class="fs-5 fw-bold">
                                            <?php echo $product_data["title"]; ?>
                                        </span><br />
                                        <span class="fs-6">
                                            <?php echo $qty_data["quantity_total"]; ?> items
                                        </span><br />
                                        <span class="fs-6">$
                                            <?php echo $qty_data["quantity_total"] * $product_data["price"]; ?> .00
                                        </span>
                                    </div>
                                    <?php   } else {    ?>
                                    <!-- empty product -->
                                    <div class="col-12 text-center shadow">
                                        <img src="resource/empty.svg" class="img-fluid rounded-top" style="height: 250px;" />
                                    </div>
                                    <div class="col-12 text-center my-3">
                                        <span class="fs-5 fw-bold">Items Not Sold Yet.</span><br />
                                        <span class="fs-6">0 items</span><br />
                                        <span class="fs-6">$ 0 .00</span>
                                    </div>
                                    <!-- empty product -->
                                    <?php    }    ?>
                                <div class="col-12 mb-3">
                                    <div class="first-place"></div>
                                </div>
                            </div>
                        </div>
                        <div class="offset-1 col-10 col-md-4 my-3 rounded bg-dark">
                            <div class="row g-1">
                                <?php
                                if ($freq_num > 0) {
                                    $profile_rs = Database::search("SELECT * FROM `profile_img` WHERE `user_email`='" . $product_data["user_email"] . "'");
                                    $profile_data = $profile_rs->fetch_assoc();
                                    $user_rs1 = Database::search("SELECT * FROM `user` WHERE `email`='" . $product_data["user_email"] . "'");
                                    $user_data1 = $user_rs1->fetch_assoc();
                                    ?>
                                    <div class="col-12 text-center">
                                        <label class="form-label fs-4 fw-bold text-decoration-underline">Most Famouse
                                            Developer</label>
                                    </div>
                                    <div class="col-12 text-center shadow">
                                        <img src="<?php echo $profile_data["path"]; ?>" class="img-fluid rounded-top"
                                            style="height: 250px;" />
                                    </div>
                                    <div class="col-12 text-center my-3">
                                        <span class="fs-5 fw-bold">
                                            <?php echo $user_data1["first_name"] . " " . $user_data1["last_name"]; ?>
                                        </span><br />
                                        <span class="fs-6">
                                            <?php echo $user_data1["email"]; ?>
                                        </span><br />
                                        <span class="fs-6">
                                            <?php echo $user_data1["mobile"]; ?>
                                        </span>
                                    </div>
                                    <?php
                                } else {
                                    ?>
                                    <!-- empty user -->
                                    <div class="col-12 text-center">
                                        <label class="form-label fs-4 fw-bold text-decoration-underline">Most Famouse
                                            Developer</label>
                                    </div>
                                    <div class="col-12 text-center shadow">
                                        <img src="resources/new_user.svg" class="img-fluid rounded-top"
                                            style="height: 250px;" />
                                    </div>
                                    <div class="col-12 text-center my-3">
                                        <span class="fs-5 fw-bold">----- -----</span><br />
                                        <span class="fs-6">-----</span><br />
                                        <span class="fs-6">----------</span>
                                    </div>
                                    <!-- empty user -->
                                    <?php      }     ?>
                                <div class="col-12 mb-3">
                                    <div class="first-place"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="bootstrap.bundle.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="script.js"></script>
        <script>
            // Set a specific date and time initially
            function dateTime() {
                const specificDate = new Date();
                const dateElement = document.getElementById('date');
                const timeElement = document.getElementById('time');
                const options = { weekday: 'short', year: 'numeric', month: 'long', day: 'numeric' };
                dateElement.innerText = specificDate.toLocaleDateString(undefined, options);
                const timeOptions = { hour: 'numeric', minute: 'numeric', second: 'numeric', hour12: true };
                timeElement.innerText = specificDate.toLocaleTimeString(undefined, timeOptions);
            }
            dateTime();
            setInterval(dateTime, 1000);
        </script>
    </body>
    </html>
    <?php
} else {
    echo ("You are not a valid user.");
}
?>