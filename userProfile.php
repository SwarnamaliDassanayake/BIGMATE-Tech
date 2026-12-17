<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile | Bigmate</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="resources/bigmateIcon.png" />
</head>
<body style="background-color:black;">
    <div class="container-fluid">
        <div class="row">
            <?php
            require "header.php";
            include "connection.php";
            if (isset($_SESSION["user"])) {
                $email = $_SESSION["user"]["email"];
                $details_rs = Database::search("SELECT * FROM `user` 
                INNER JOIN `gender` ON user.gender_id=gender.id
                WHERE `email`='" . $email . "'");
                $image_rs = Database::search("SELECT * FROM `profile_img` WHERE `user_email`='" . $email . "'");
                $address_rs = Database::search("SELECT * FROM `address`  INNER JOIN `country` ON `address`.`country_id` = `country`.`id` WHERE `user_email`='" . $email . "'");
                $developer_rs = Database::search("SELECT * FROM `developer` WHERE `user_email`='" . $email . "'");
                $user_details = $details_rs->fetch_assoc();
                $image_details = $image_rs->fetch_assoc();
                $address_details = $address_rs->fetch_assoc();
                $developer_details = $developer_rs->fetch_assoc();
                ?>
                <div class="col-12 bg-dark">
                    <div class="row">
                        <div class="col-12 bg-black rounded mt-2 mb-0">
                            <div class="row g-2">
                                <div class="col-md-3 border-end">
                                    <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                                        <?php
                                        if (empty($image_details["path"])) {
                                            ?>
                                            <img src="resources/new_user.svg" class="rounded mt-5" style="width: 150px;"
                                                id="img" />
                                            <?php
                                        } else {
                                            ?>
                                            <img src="<?php echo $image_details["path"]; ?>" class="rounded mt-5" id="img"
                                                style="width: 150px;" />
                                            <?php
                                        }
                                        ?>
                                        <span
                                            class="fw-bold"><?php echo $user_details["first_name"] . " " . $user_details["last_name"] ?></span>
                                        <span class="fw-bold text-success"><?php echo $email; ?></span>

                                        <input type="file" class="d-none" id="profileimage" />
                                        <label for="profileimage" class="btn btn-primary mt-5"
                                            onclick="changeProfileImg();">Update Profile Image</label>
                                    </div>
                                </div>
                                <div class="col-md-5 border-end">
                                    <div class="p-3 py-5">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h4 class="fw-bold">Profile Settings</h4>
                                        </div>
                                        <div class="row mt-3 g-2">
                                            <div class="col-6">
                                                <label class="form-label">First Name</label>
                                                <input id="firstname" type="text" class="form-control"
                                                    value="<?php echo $user_details["first_name"]; ?>" />
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Last Name</label>
                                                <input id="lastname" type="text" class="form-control"
                                                    value="<?php echo $user_details["last_name"]; ?>" />
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">NIC</label>
                                                <input type="text" class="form-control" id="nic"
                                                    value="<?php echo $user_details["nic"]; ?>" />
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Mobile</label>
                                                <input id="mobile" type="text" class="form-control"
                                                    value="<?php echo $user_details["mobile"]; ?>" />
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Password</label>
                                                <div class="input-group">
                                                    <input type="password" class="form-control"
                                                        value="<?php echo $user_details["password"]; ?>" readonly />
                                                    <span class="input-group-text bg-primary" style="cursor: pointer;"
                                                        id="basic-addon2" onmouseover="show();" onmouseleave="hide();">
                                                        <i id="eye-icon" class="bi bi-eye-slash-fill text-white"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Email</label>
                                                <input type="text" class="form-control" readonly
                                                    value="<?php echo $user_details["email"]; ?>" />
                                            </div>
                                            <?php
                                            $gender_rs = Database::search("SELECT * FROM `gender`");
                                            ?>
                                            <div class="col-6">
                                                <label class="form-label">Gender</label>
                                                <select class="form-select" id="gender">
                                                    <?php
                                                    for ($x = 0; $x < $gender_rs->num_rows; $x++) {
                                                        $gender_data = $gender_rs->fetch_assoc();
                                                        ?>
                                                        <option class="text-dark" value="<?php echo $gender_data["id"]; ?>" <?php
                                                           if (!empty($user_details["gender_id"])) {
                                                               if ($gender_data["id"] == $user_details["gender_id"]) {
                                                                   ?>selected<?php
                                                               }
                                                           }
                                                           ?>>
                                                            <?php echo $gender_data["gender_name"]; ?>
                                                        </option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Registered Date</label>
                                                <input type="text" class="form-control" readonly
                                                    value="<?php echo $user_details["joined_date"]; ?>" />
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Address Name / Apartment / No.</label>
                                                <?php
                                                if (empty($address_details["no"])) {
                                                    ?>
                                                    <input id="no" type="text" class="form-control" />
                                                    <?php
                                                } else {
                                                    ?>
                                                    <input id="no" type="text" class="form-control"
                                                        value="<?php echo $address_details["no"]; ?>" />
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Address Line 01</label>
                                                <?php
                                                if (empty($address_details["line1"])) {
                                                    ?>
                                                    <input id="line1" type="text" class="form-control" />
                                                    <?php
                                                } else {
                                                    ?>
                                                    <input id="line1" type="text" class="form-control"
                                                        value="<?php echo $address_details["line1"]; ?>" />
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Address Line 02</label>
                                                <?php
                                                if (empty($address_details["line2"])) {
                                                    ?>
                                                    <input id="line2" type="text" class="form-control" />
                                                    <?php
                                                } else {
                                                    ?>
                                                    <input id="line2" type="text" class="form-control"
                                                        value="<?php echo $address_details["line2"]; ?>" />
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                            <?php
                                            $country_rs = Database::search("SELECT * FROM `country` ");
                                            ?>
                                            <div class="col-6">
                                                <label class="form-label">Country</label>
                                                <select class="form-select" id="country">

                                                    <?php
                                                    for ($x = 0; $x < $country_rs->num_rows; $x++) {
                                                        $country_data = $country_rs->fetch_assoc();
                                                        ?>
                                                        <option class="text-dark" value="<?php echo $country_data["id"]; ?>" <?php
                                                           if (!empty($country_data["id"])) {
                                                               if ($country_data["id"] == $address_details["country_id"]) {
                                                                   ?>selected<?php
                                                               }
                                                           }
                                                           ?>>
                                                            <?php echo $country_data["name"]; ?>
                                                        </option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Postal Code</label>
                                                <?php
                                                if (empty($address_details["postalcode"])) {
                                                    ?>
                                                    <input id="postalcode" type="text" class="form-control" />
                                                    <?php
                                                } else {
                                                    ?>
                                                    <input id="postalcode" type="text" class="form-control"
                                                        value="<?php echo $address_details["postalcode"]; ?>" />
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                            <div class="col-12 d-grid mt-3">
                                                <button class="btn btn-primary" onclick="updateProfile();">Update My
                                                    Profile</button>
                                            </div>
                                            <!--develper-->
                                            <?php
                                            if (empty($developer_details["portfolio_link"])) {
                                                ?>
                                                <hr class="col-12 mt-5">
                                                <div class="col-12 d-grid mt-3">
                                                    <div class="col-12">
                                                        <label class="form-label">Portfolio link</label>
                                                        <input type="text" class="form-control" id="portfolio" type="text"
                                                            placeholder="Enter Your Portfolio Link" />
                                                    </div>
                                                    <button class="btn btn-success col-4 offset-8 mt-2"
                                                        onclick="activeDeveloper();">Active</button>
                                                </div>
                                                <?php  } else {  ?>
                                                <hr class="col-12 mt-5">
                                                <div class="col-12 d-grid mt-3">
                                                    <div class="col-12">
                                                        <label class="form-label">Portfolio link</label>

                                                        <input type="text" class="form-control text-break" id="portfolio" type="text"
                                                            readonly  target="_blank"
                                                            value="<?php echo $developer_details["portfolio_link"]; ?>" />
                                                    </div>
                                                    <button class="btn btn-danger col-4 offset-8 mt-2" 
                                                    onclick="deactivateDeveloper();">Deactive</button>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                            <!--develper-->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="row">
                                        <span class="fw-bold text-success mt-5">Display ads</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php   } else {  ?>
                <script>
                    window.location = "index.php";
                </script>
                <?php  } ?>
            <?php require "footer.php"; ?>
        </div>
    </div>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script>
        var passwordInput = document.querySelector('.form-control[type="password"]');
        var eyeIcon = document.getElementById('eye-icon');

        function show() {
            passwordInput.type = 'text';
            eyeIcon.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
        }

        function hide() {
            passwordInput.type = 'password';
            eyeIcon.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
        }
    </script>
</body>
</html>