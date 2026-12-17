<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Advanced Search | Bigmate</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"
        rel="stylesheet">
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="datepicker.css" />

    <link rel="icon" href="resources/bigmateIcon.png" />

</head>

<body class="bg-black" style="overflow-x: hidden;">

    <div class="container-fluid">
        <div class="row">

            <div class="col-12 bg-dark mb-3">
                <div class="row">

                    <?php
                    include "header.php";
                    include "connection.php";
                    ?>
                </div>
            </div>

            <div class="col-12 bg-dark mb-2">
                <div class="row">

                    <div class="col-6 ">
                        <div class="mt-2 mb-2 logo " style="height: 60px;"></div>
                    </div>
                    <div class="col-6 ">
                        <P class="fs-1 text-light fw-bold mt-2 pt-2">Advanced Search</P>
                    </div>

                </div>
            </div>

            <div class="offset-md-2 col-12 col-md-8 mb-3 bg-dark rounded">
                <div class="row">

                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 col-md-10 mt-2 mb-2 p-md-3">
                                <input type="text" class="form-control" placeholder="Type keyword to search..."
                                    id="text" />
                            </div>
                            <div class="col-12 col-md-2 mt-2 mb-3 d-grid p-md-3">
                                <button class="btn btn-primary" onclick="advancedSearch(0);">Search</button>
                            </div>

                            <hr class="border border-3 border-primary col-11 mx-auto">
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="row">

                        <div class="col-12">
                            <div class="row">

                                <div class="col-12 col-md-3 mb-3">
                                    <select class="form-select" id="category">
                                        <option value="0" class="text-dark">Select Category</option>
                                        <?php
                                        $category_rs = Database::search("SELECT * FROM `category`");
                                        $category_num = $category_rs->num_rows;

                                        for ($x = 0; $x < $category_num; $x++) {
                                            $category_data = $category_rs->fetch_assoc();
                                            ?>
                                            <option class="text-dark" value="<?php echo $category_data["id"]; ?>">
                                                <?php echo $category_data["name"]; ?>
                                            </option>
                                            <?php
                                        }

                                        ?>
                                    </select>
                                </div>

                                <div class="col-12 col-md-3 mb-3">
                                    <select class="form-select" id="developer">
                                        <option value="0" class="text-dark">Select Developer</option>
                                        <?php
                                        $developer_rs = Database::search("SELECT * FROM `developer` ");
                                        $developer_num = $developer_rs->num_rows;

                                        for ($x = 0; $x < $developer_num; $x++) {
                                            $developer_data = $developer_rs->fetch_assoc();
                                            ?>
                                            <option class="text-dark" value="<?php echo $developer_data["id"]; ?>">
                                                <?php echo $developer_data["user_email"]; ?>
                                            </option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-12 col-md-3 mb-3">
                                    <select class="form-select" id="theme">
                                        <option value="0" class="text-dark">Select Colour Theme</option>
                                        <?php
                                        $theme_rs = Database::search("SELECT * FROM `theme` ");
                                        $theme_num = $theme_rs->num_rows;

                                        for ($x = 0; $x < $theme_num; $x++) {
                                            $theme_data = $theme_rs->fetch_assoc();
                                            ?>
                                            <option class="text-dark" value="<?php echo $theme_data["id"]; ?>">
                                                <?php echo $theme_data["name"]; ?>
                                            </option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-12 col-md-3 mb-3">
                                    <select class="form-select" id="color">
                                        <option value="0" class="text-dark">Select Main Colour</option>
                                        <?php
                                        $colour_rs = Database::search("SELECT * FROM `colour` ");
                                        $colour_num = $colour_rs->num_rows;

                                        for ($x = 0; $x < $colour_num; $x++) {
                                            $colour_data = $colour_rs->fetch_assoc();
                                            ?>
                                            <option class="text-dark" value="<?php echo $colour_data["id"]; ?>">
                                                <?php echo $colour_data["colour"]; ?>
                                            </option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-6 col-md-3 mb-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="datepicker-from"
                                            placeholder="Released Date From...">
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 mb-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="datepicker-to"
                                            placeholder="Released Date To...">
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 mb-3">
                                    <input type="text" class="form-control" placeholder="Price From..."
                                        id="pricefrom" />
                                </div>

                                <div class="col-6 col-md-3 mb-3">
                                    <input type="text" class="form-control" placeholder="Price To..." id="priceto" />
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <div class="offset-md-2 col-12 col-md-8 bg-dark rounded mb-3">
            <div class="row">
                <div class="offset-5 offset-md-8 col-7 col-md-4 mt-2 mb-2">
                    <select id="sort"
                        class="form-select border border-top-0 border-start-0 border-end-0 border-2 border-dark">
                        <option class="text-dark" value="0">SORT BY</option>
                        <option class="text-dark" value="1">PRICE LOW TO HIGH</option>
                        <option class="text-dark" value="2">PRICE HIGH TO LOW</option>
                        <option class="text-dark" value="3">VERSION OLDER TO LATEST</option>
                        <option class="text-dark" value="4">VERSION LATEST TO OLDER</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="offset-md-2 col-12 col-md-8 bg-dark rounded mb-3">
            <div class="row">
                <div class="offset-md-1 col-12 col-md-10 text-center">
                    <div class="row" id="view_area">
                        <div class="offset-5 col-2 mt-5">
                            <span class="fw-bold text-black-50"><i class="bi bi-search h1"
                                    style="font-size: 100px;"></i></span>
                        </div>
                        <div class="offset-3 col-6 mt-3 mb-5">
                            <span class="h1 text-light fw-bold">No Items Searched Yet...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include "footer.php"; ?>

    </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script>
        $(document).ready(function () {
            $('#datepicker-from').datepicker({
                format: 'yyyy/mm/dd',
                todayHighlight: true,
                autoclose: true
            });

            $('#datepicker-to').datepicker({
                format: 'yyyy/mm/dd',
                todayHighlight: true,
                autoclose: true
            });
        });
    </script>
</body>

</html>