<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Bigmate</title>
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
            $mail = $_SESSION["user"]["email"];
            ?>
            <div class="col-12">
                <hr />
            </div>
            <div class="col-12 py-5 px-4">
                <div class="row overflow-hidden shadow rounded">
                    <div class="col-12 col-lg-5 px-0">
                        <div class="bg-dark">
                            <div class="bg-dark px-4 py-2">
                                <div class="col-12">
                                    <h5 class="mb-0 py-1">Recents</h5>
                                </div>
                                <div class="col-12">
                                    <?php
                                    $msg_rs = Database::search("SELECT DISTINCT * FROM `chat` WHERE `to`='" . $mail . "' ORDER BY `date` DESC");
                                    $msg_num = $msg_rs->num_rows;
                                    ?>
                                    <!--  -->
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="home-tab" data-bs-toggle="tab"
                                                data-bs-target="#home" type="button" role="tab" aria-controls="home"
                                                aria-selected="true">Received</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                data-bs-target="#profile" type="button" role="tab"
                                                aria-controls="profile" aria-selected="false">Sent</button>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="home" role="tabpanel"
                                            aria-labelledby="home-tab">
                                            <div class="message_box" id="message_box">
                                                <?php
                                                for ($x = 0; $x < $msg_num; $x++) {
                                                    $msg_data = $msg_rs->fetch_assoc();
                                                    $from = $msg_data["from"];
                                                    $user_rs = Database::search("SELECT * FROM `chat` INNER JOIN `user` ON chat.`from`=user.email WHERE `email`='" . $from . "'");
                                                    $user_data = $user_rs->fetch_assoc();
                                                    $img_rs = Database::search("SELECT * FROM `profile_img` WHERE `user_email`='" . $from . "'");
                                                    $img_data = $img_rs->fetch_assoc();
                                                    ?>
                                                    <div class="list-group rounded-0"
                                                        onclick="viewUserMessage('<?php echo $sender; ?>');">
                                                        <a href="#"
                                                            class="list-group-item list-group-item-action text-dark rounded-0 "
                                                            style="background-color:#010152;">
                                                            <div class="media">
                                                                <?php
                                                                if (isset($img_data["path"])) {
                                                                    ?>
                                                                    <img src="<?php echo $img_data["path"]; ?>" width="50px"
                                                                        class="rounded-circle">
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <img src="resources/new_user.svg" width="50px"
                                                                        class="rounded-circle">
                                                                    <?php
                                                                }
                                                                ?>
                                                                <div class="me-4">
                                                                    <div
                                                                        class="d-flex align-items-center justify-content-between mb-1 ">
                                                                        <h6 class="mb-0 fw-bold"><?php echo $from; ?></h6>
                                                                        <small
                                                                            class="small fw-bold"><?php echo $msg_data["date"]; ?></small>

                                                                    </div>
                                                                    <p class="mb-0"><?php echo $msg_data["message"]; ?></p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <?php }  ?>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="profile" role="tabpanel"
                                            aria-labelledby="profile-tab">
                                            <div class="message_box" id="message_box">
                                                <?php
                                                $msgto_rs = Database::search("SELECT DISTINCT * FROM `chat` WHERE `from`='" . $mail . "' ORDER BY `date` DESC");
                                                $msgto_num = $msgto_rs->num_rows;
                                                for ($y = 0; $y < $msgto_num; $y++) {
                                                    $msgto_data = $msgto_rs->fetch_assoc();
                                                    $to = $msgto_data["to"];
                                                    $user_rs2 = Database::search("SELECT * FROM `user` INNER JOIN `profile_img` ON 
                                                user.email=profile_img.user_email WHERE `user_email`='" . $to . "'");
                                                    $user_data2 = $user_rs2->fetch_assoc();
                                                    ?>
                                                    <div class="list-group rounded-0"
                                                        onclick="viewUserMessage('<?php echo $receiver; ?>');">
                                                        <a href="#"
                                                            class="list-group-item list-group-item-action text-black rounded-0 bg-secondary">
                                                            <div class="media">
                                                                <?php
                                                                if (isset($user_data2["path"])) {  ?>
                                                                    <img src="<?php echo $user_data2["path"]; ?>" width="50px"
                                                                        class="rounded-circle">
                                                                    <?php  } else {   ?>
                                                                    <img src="resources/new_user.svg" width="50px"
                                                                        class="rounded-circle">
                                                                    <?php   }    ?>
                                                                <div class="me-4">
                                                                    <div
                                                                        class="d-flex align-items-center justify-content-between mb-1 ">
                                                                        <h6 class="mb-0 fw-bold"><?php echo $to; ?></h6>
                                                                        <small
                                                                            class="small fw-bold"><?php echo $msgto_data["date"]; ?></small>

                                                                    </div>
                                                                    <p class="mb-0"><?php echo $msgto_data["message"]; ?>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <?php  }   ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-7 px-0">               
                        <div class="col-12 col-md-11 mt-4">
                            <div class="row mx-auto">
                                <div class="col-5 col-md-4">
                                    <label class="form-label fs-4 fw-bold">Select Receiver : </label>
                                </div>
                                <div class="col-7 col-md-8">
                                    <select class="form-select" id="select_user">
                                        <option value="0" class="text-dark">Select Developer</option>
                                        <?php
                                        $select_rs = Database::search("SELECT * FROM `developer`");
                                        $select_num = $select_rs->num_rows;
                                        for ($z = 0; $z < $select_num; $z++) {
                                            $selected_data = $select_rs->fetch_assoc();
                                            if ($selected_data["user_email"] != $mail) {
                                                ?>
                                                <option class="text-dark" value="<?php echo $selected_data["user_email"]; ?>">
                                                    <?php echo $selected_data["user_email"]; ?>
                                                </option>
                                                <?php  }  } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row px-4 py-5 text-white chat_box" id="chat_box">
                            <!-- view area -->
                        </div>
                        <!-- txt -->
                        <div class="col-12 px-2">
                            <div class="row">
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control rounded border-0 py-3 bg-light"
                                        placeholder="Type a message ..." aria-describedby="send_btn" id="msg_txt" />
                                    <button class="btn btn-light fs-2" id="send_btn" onclick="send_msg();"><i
                                            class="bi bi-send-fill fs-1"></i></button>
                                </div>
                            </div>
                        </div>
                        <!-- txt -->
                    </div>
                </div>
            </div>
            <?php include "footer.php"; ?>
        </div>
    </div>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>
</html>