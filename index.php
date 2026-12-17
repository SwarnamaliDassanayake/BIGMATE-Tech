<?php
include "connection.php"; // can be using 'require' or 'include'. say get connection file.
?>


<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Bigmate Tech</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/bigmateIcon.png" />

</head>

<body class="main-body">

    <div class="container-fluid vh-100 d-flex justify-content-center">
        <div class="row align-content-center">

            <!-- header -->
            <div class="col-12">
                <div class="row">
                    <div class="col-12 logo"></div>
                    <div class="col-12">
                        <p class="text-center title01">Hi, Welcome to BIGMATE Tech</p>
                    </div>
                </div>
            </div>
            <!-- header -->

            <!-- content -->
            <div class="col-12 p-3">
                <div class="row">
                    <div class="col-6 d-none d-lg-block background"></div>
                
                   <!-- signinbox -->
                   <div class="col-12 col-lg-6 d-none" id="signInBox">
                        <div class="row g-2">
                            <div class="col-12">
                                <p class="title02">Sign In</p>
                            </div>
                            <div class="col-12 d-none" id="msgdiv1">
                                <div class="alert alert-danger" role="alert" id="msg1">
                                </div>
                            </div>

                            <?php //Ceck data
                            $email = "";
                            $password = "";

                            if (isset($_COOKIE["email"])) {
                                $email = $_COOKIE["email"];
                            }

                            if (isset($_COOKIE["password"])) {
                                $password = $_COOKIE["password"];
                            }
                            ?>

                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="email2" value="<?php echo $email; ?>" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" id="password2"
                                    value="<?php echo $password; ?>" />
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberme" />
                                    <label class="form-check-label">Remember Me</label>
                                </div>
                            </div>
                            <div class="col-6 text-end">
                                <a href="#" class="link-primary" onclick="forgotPassword();">Forgot Password?</a>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-primary" onclick="signIn();">Sign In</button>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-danger" onclick="changeView();">New to eShop? Join Now</button>
                            </div>
                        </div>
                    </div>
                    <!-- signinbox -->

                    <!-- signupbox -->
                    <div class="col-12 col-lg-6" id="signUpBox">
                        <div class="row g-2">
                            <div class="col-12">
                                <p class="title02">Create New Account</p>
                            </div>
                            <div class="col-12 d-none " id="msgdiv">
                                <div class="alert alert-danger " role="alert" id="msg">
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" placeholder="ex:- John" id="firstname" />
                            </div>
                            <div class="col-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" placeholder="ex:- Doe" id="lastname" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" placeholder="ex:- john@gmail.com" id="email" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" placeholder="ex:- **********"
                                        id="password" />
                                    <span class="input-group-text bg-primary" style="cursor: pointer;" id="basic-addon2"
                                        onclick="showPassword();">
                                        <i id="eye-icon" class="bi bi-eye-slash-fill text-white"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Mobile</label>
                                <input type="text" class="form-control" placeholder="ex:- 0771234568" id="mobile" />
                            </div>
                            <div class="col-6">
                                <label class="form-label">Country</label>
                                <select class="form-control" id="country">
                                    <option class="text-dark" value="0">Select Country</option>
                                    <?php
                                    $rs = Database::search("SELECT * FROM `country`"); 
                                    $num = $rs->num_rows; 
                                    
                                    for ($x = 0; $x < $num; $x++) {
                                        $data = $rs->fetch_assoc(); 
                                        ?>

                                        <option style="max-width: 250px;" class="text-dark"
                                            value="<?php echo $data["id"]; ?>">
                                            <?php echo $data["name"]; ?>
                                        </option> 

                                        <?php
                                    }
                                    ?>

                                </select>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-primary" onclick="signUp();">Sign Up</button>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-dark" onclick="changeView();">Already have an account? Sign
                                    In</button>
                            </div>
                        </div>
                    </div>
                    <!-- signupbox -->
                </div>
            </div>

            <!-- content -->
            <!-- modal -->
            <div class="modal custom-modal" tabindex="-1" id="forgotPasswordModal">
                <div class="modal-dialog">
                    <div class="modal-content" style=" background-color: rgb(2, 2, 45);">
                        <div class="modal-header">
                            <h5 class="modal-title">Reset Password</h5>
                            <button type="button" class="btn-close" style="background-color: red;"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label">New Password</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="newpassword">
                                        <button id="newpasswordbtn" class="btn btn-outline-warning button-outline-yellow"
                                            type="button" onclick="showPassword1();">Show</button>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Re-type New Password</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="retypepassword">
                                        <button id="retypepasswordbtn" class="btn btn-outline-warning button-outline-yellow"
                                            type="button" onclick="showPassword2();">Show</button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Verification Code</label>
                                    <input type="text" class="form-control" id="verificationcode">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal" onclick="closeModal();">Close</button>
                            <button type="button" class="btn btn-success btn-sm"
                                onclick="resetPassword();">Reset</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal -->

            <!-- footer -->
            <div class="col-12 fixed-bottom d-none d-lg-block">
                <p class="text-center">&copy; 2024 Bigmate Tech || All Rights Reserved</p>
            </div>
            <!-- footer -->
        </div>
    </div>
    <script src="script.js"></script>
    <script src="bootstrap.js"></script>
    <script>
    function closeModal() {
        document.getElementById('signInBox').style.display; 
    }
</script>
</body>
</html>