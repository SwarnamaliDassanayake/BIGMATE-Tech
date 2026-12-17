<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer Sign In | Bigmate</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="resources/bigmateIcon.png" />
</head>
<body class="main-body">
    <div class="container-fluid justify-content-center" style="margin-top: 100px;">
        <div class="row align-content-center">
            <!-- content -->
            <div class="col-12">
                <div class="row">
                    <div class="col-12 logo"></div>
                    <div class="col-12">
                        <p class="text-center title01">Hi, Welcome to Bigmate Developers.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 p-5">
                <div class="row">
                    <div class="col-6 d-none d-lg-block background" style="height: 250px;"></div>
                    <div class="col-12 col-lg-6 d-block">
                        <div class="row g-3">
                            <div class="col-12">
                                <p class="title02">Sign In to your Account.</p>
                            </div>
                            <?php
                            session_start();
                            if (isset($_SESSION["user"])) {
                                $email = $_SESSION["user"]["email"];
                                ?>
                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="ex: contact.bigmate@gmail.com"
                                        id="email" value="<?php echo $email; ?>" />
                                </div>
                            <?php } ?>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-primary" onclick="developerVerification();">Send Verification
                                    Code</button>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <a class="btn btn-danger" href="home.php">Back to Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content -->
            <!-- verification -->
            <div class="modal" tabindex="-1" id="verificationModal">
                <div class="modal-dialog">
                    <div class="modal-content" style=" background-color: rgb(2, 2, 45);">
                        <div class="modal-header">
                            <h5 class="modal-title">Developer Log In</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                style="background-color: red;"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Enter Your Verification Code</label>
                            <input type="text" class="form-control" id="verification">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                                onclick="closeModal();">Close</button>
                            <button type="button" class="btn btn-success"
                                onclick="verify();">Verify</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- verification -->
            <!-- footer -->
            <div class="col-12 fixed-bottom d-none d-lg-block">
                <p class="text-center">&copy; 2024 Bigmate Tech || All Rights Reserved</p>
            </div>
            <!-- footer -->
        </div>
    </div>
    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script>
   function closeModal() {
    document.getElementById('verificationModal').style.display = 'none'; 
}
    </script>
</body>
</html>