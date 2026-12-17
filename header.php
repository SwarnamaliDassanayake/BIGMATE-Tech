<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="col-12" style="background-color:#010152;">
        <div class="row mt-1 mb-1">
            <div class="offset-lg-1 col-12 col-lg-3 align-self-start mt-2">
                <?php
                session_start();

                if (isset($_SESSION["user"])) {
                    $data = $_SESSION["user"];
                    ?>
                    <span class="text-lg-start text-warning fw-bold"><b>Hi
                        </b>&nbsp;<?php echo $data["first_name"]; ?></span> |
                    <span class="text-lg-start fw-bold signout" onclick="signOut();">SignOut</span> |
                    <?php
                } else {
                    ?>
                    <a href="index.php" class="text-decoration-none fw-bold">Sign In or Register</a> |
                    <?php
                }
                ?>
                <span class="text-lg-start fw-bold" style="cursor: pointer;">About Us</span> |
                <a class="bi bi-house-fill fs-6 text-light" style="cursor: pointer;" href="home.php"></a>
            </div>
            <div class="col-12 col-lg-3 offset-lg-5 align-self-end" style="text-align: center;">
                <div class="row">
                    <div class="col-2 col-lg-3 mt-2">
                        <div class="row">
                            <span class="text-start fw-bolder"><a class="dropdown-item"
                                    href="developerSignin.php">Developer</a></span>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            My Bigmate
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="userProfile.php">My Profile</a></li>
                            <li><a class="dropdown-item" href="cart.php">My Cart</a></li>
                            <li><a class="dropdown-item" href="watchlist.php">My Watchlist</a></li>
                            <li><a class="dropdown-item" href="purchasingHistory.php">Purchase History</a></li>
                            <li><a class="dropdown-item" href="userMessages.php">Messages</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script src="script.js"></script>
</body>
</html>