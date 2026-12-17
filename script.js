/*-- index-- */
function changeView() {
    var signInBox = document.getElementById("signInBox");
    var signUpBox = document.getElementById("signUpBox");

    signInBox.classList.toggle("d-none");
    signUpBox.classList.toggle("d-none");
}

function signUp() {
    var firstName = document.getElementById("firstname");
    var lastName = document.getElementById("lastname");
    var email = document.getElementById("email");
    var password = document.getElementById("password");
    var mobile = document.getElementById("mobile");
    var country = document.getElementById("country");

    var form = new FormData();
    form.append("firstname", firstName.value);
    form.append("lastname", lastName.value);
    form.append("email", email.value);
    form.append("password", password.value);
    form.append("mobile", mobile.value);
    form.append("country", country.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;

            if (response == "success") {
                document.getElementById("msg").innerHTML = "Registration Successfull";
                document.getElementById("msg").className = "alert alert-success";
                document.getElementById("msgdiv").className = "d-block";

            } else {
                document.getElementById("msg").innerHTML = response;
                document.getElementById("msgdiv").className = "d-block";
            }

        }
    }

    request.open("POST", "signUpProcess.php", true);
    request.send(form);

}

function signIn() {

    var email = document.getElementById("email2");
    var password = document.getElementById("password2");
    var rememberme = document.getElementById("rememberme");

    var form = new FormData();
    form.append("email", email.value);
    form.append("password", password.value);
    form.append("rememberme", rememberme.checked);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;

            if (response == "Success") {
                window.location = "home.php";
            } else {
                document.getElementById("msg1").innerHTML = response;
                document.getElementById("msgdiv1").className = "d-block";
            }

        }
    }

    request.open("POST", "signInProcess.php", true);
    request.send(form);

}

var forgotPasswordModal;//globle variable

function forgotPassword() {

    var email = document.getElementById("email2");
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var text = request.responseText;

            if (text == "Success") {

                alert("Verification Code has Successfully. Please Check You E-mail");
                var modal = document.getElementById("forgotPasswordModal");
                forgotPasswordModal = new bootstrap.Modal(modal);//get bootstrap modal
                forgotPasswordModal.show();


            } else {
                document.getElementById("msg1").innerHTML = text;
                document.getElementById("msgdiv1").className = "d-block";
            }
        }
    }

    request.open("GET", "forgotPasswordProcess.php?email=" + email.value, true);
    request.send();
}

function showPassword() {
    var passwordInput = document.getElementById('password');
    var eyeIcon = document.getElementById('eye-icon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
    }
}

function showPassword1() {

    var textfield = document.getElementById("newpassword");
    var button = document.getElementById("newpasswordbtn");

    if (textfield.type == "password") {
        textfield.type = "text";
        button.innerHTML = "Hide";
    } else {
        textfield.type = "password";
        button.innerHTML = "Show";
    }

}

function showPassword2() {

    var textfield = document.getElementById("retypepassword");
    var button = document.getElementById("retypepasswordbtn");

    if (textfield.type == "password") {
        textfield.type = "text";
        button.innerHTML = "Hide";
    } else {
        textfield.type = "password";
        button.innerHTML = "Show";
    }
}

function resetPassword() {
    var email2 = document.getElementById("email2");
    var newPassword = document.getElementById("newpassword");
    var retypePassword = document.getElementById("retypepassword");
    var verificationcode = document.getElementById("verificationcode");

    // Client-side validation
    if (newPassword.value === "") {
        alert("Please Enter Your New Password.");
        newPassword.focus();
        return false; // Added to prevent form submission
    } else if (newPassword.value.length < 5 || newPassword.value.length > 20) {
        alert("Password Must Contain 5 to 20 Characters.");
        newPassword.focus();
        return false; // Added to prevent form submission
    } else if (!/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{5,20}$/.test(newPassword.value)) {
        alert("Password must contain Letters, Numbers, and at least One Symbol.");
        newPassword.focus();
        return false; // Added to prevent form submission
    } else if (retypePassword.value === "") {
        alert("Please Re-Type Your Password.");
        retypePassword.focus();
        return false; // Added to prevent form submission
    } else if (retypePassword.value.length < 5 || retypePassword.value.length > 20) {
        alert("Password Must Contain 5 to 20 Characters.");
        retypePassword.focus();
        return false; // Added to prevent form submission
    } else if (!/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{5,20}$/.test(retypePassword.value)) {
        alert("Password must contain Letters, Numbers, and at least One Symbol.");
        retypePassword.focus();
        return false; // Added to prevent form submission
    } else if (newPassword.value !== retypePassword.value) {
        alert("Password does not match.");
        return false; // Added to prevent form submission
    } else if (verificationcode.value === "") {
        alert("Please Enter your verificationcode code.");
        verificationcode.focus();
        return false; // Added to prevent form submission
    } else {
        var form = new FormData();
        form.append("email2", email2.value);
        form.append("newpassword", newPassword.value);
        form.append("retypepassword", retypePassword.value);
        form.append("verificationcode", verificationcode.value);

        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState === 4) {
                if (request.status === 200) {
                    var response = request.responseText.trim();
                    if (response === "success") {
                        alert("Password updated successfully.");
                        forgotPasswordModal.hide();
                        document.getElementById('signInBox').style.display = 'block';
                    } else {
                        alert(response);
                    }
                } else {
                    alert("An error occurred while processing the request.");
                }
            }
        };

        request.open("POST", "resetPasswordProcess.php", true);
        request.send(form);

        return true; // Added to allow form submission after validation
    }
}

/*-- index --*/

/*-- header --*/
function signOut() {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "success") {
                window.location.reload();
            }
        }
    }

    request.open("GET", "signOutProcess.php", true);
    request.send();

}

function changeProfileImg() {
    var img = document.getElementById("profileimage");

    img.onchange = function () {
        var file = this.files[0];
        var url = window.URL.createObjectURL(file);

        document.getElementById("img").src = url;
    }

}
/*-- header --*/

/*-- user profile --*/
function updateProfile() {
    var firstname = document.getElementById("firstname");
    var lastname = document.getElementById("lastname");
    var nic = document.getElementById("nic");
    var mobile = document.getElementById("mobile");
    var no = document.getElementById("no");
    var line1 = document.getElementById("line1");
    var line2 = document.getElementById("line2");
    var country = document.getElementById("gender");
    var country = document.getElementById("country");
    var postalcode = document.getElementById("postalcode");
    var image = document.getElementById("profileimage");

    var form = new FormData();

    form.append("firstname", firstname.value);
    form.append("lastname", lastname.value);
    form.append("nic", nic.value);
    form.append("mobile", mobile.value);
    form.append("no", no.value);
    form.append("line1", line1.value);
    form.append("line2", line2.value);
    form.append("gender", gender.value);
    form.append("country", country.value);
    form.append("postalcode", postalcode.value);
    form.append("portfolio", portfolio.value);
    form.append("i", image.files[0]);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            alert(response);
            window.location.reload();
        }
    };

    request.open("POST", "updateProfileProcess.php", true);
    request.send(form);
}


function activeDeveloper() {
    var portfolio = document.getElementById("portfolio");

    var form = new FormData();
    form.append("portfolio", portfolio.value);

    if (portfolio.value === "") {
        alert("Please Enter Your Portfolio Link.");
        portfolio.focus();
    } else if (portfolio.value.length > 400) {
        alert("Portfolio Link Must Contain 400 Characters.");
        portfolio.focus();
    } else {
        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState === 4 && request.status === 200) {
                var response = request.responseText.trim();
                if (response === "Welcome to BIGMATE developers...") {
                    alert(response);
                    window.location = "developerSignin.php";
                } else {
                    alert("Error: " + response);
                }
            }
        };

        request.open("POST", "activeDeveloperProcess.php", true);
        request.send(form);
    }
}

function deactivateDeveloper() {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState === 4 && request.status === 200) {
            var response = request.responseText.trim();
            if (response === "Thank you for joining with BIGMATE developers!") {
                alert(response);
                window.location.reload();
            } else {
                alert("Error: " + response);
            }
        }
    };

    request.open("POST", "deactiveDeveloperProcess.php", true);
    request.send();
}
/*-- user profile --*/

/*-- add & update product --*/
function changeProductImage() {
    var image = document.getElementById("imageuploader");

    image.onchange = function () {
        var file_count = image.files.length;

        // Clear all existing images
        for (var i = 0; i < 4; i++) {
            document.getElementById("i" + i).src = ""; // Clear image source
        }

        if (file_count <= 4) {
            for (var x = 0; x < file_count; x++) {
                var file = this.files[x];
                var url = window.URL.createObjectURL(file);

                document.getElementById("i" + x).src = url;
            }
        } else {
            image.value = null;
            alert(file_count + " files. You are only allowed to upload a maximum of 4 files.");
        }
    };
}
/*-- add & update product --*/


/*-- add product --*/
function addProduct() {
    var category = document.getElementById("category").value;
    var version = document.getElementById("version").value;
    var title = document.getElementById("title").value;
    var theme = document.getElementById("theme").value;
    var colour = document.getElementById("colour").value;
    var secondary = document.getElementById("secondary").value;
    var extra = document.getElementById("extra").value;
    var price = document.getElementById("price").value;
    var service = document.getElementById("service").value;
    var domestic = document.getElementById("domestic").value;
    var world = document.getElementById("world").value;
    var srsdoc = document.getElementById("srsdoc").value;
    var projectdoc = document.getElementById("projectdoc").value;
    var description = document.getElementById("description").value;

    var imageUploader = document.getElementById("imageuploader");
    var imagesCount = imageUploader.files.length;

    if (category == "0") {
        alert("Please select a Category.");
        document.getElementById("category").focus();
    } else if (version.trim() === "") {
        alert("Please enter the Version.");
        document.getElementById("version").focus();
    } else if (!/^v_\d+\.\d+\.\d+$/.test(version)) {
        alert("Version must start with 'v_' and follow the format 'v_major.minor.patch'.");
        document.getElementById("version").focus();
    } else if (version.length > 10) {
        alert("Version must contain fewer than 10 characters.");
        document.getElementById("version").focus();
    } else if (title.trim() === "") {
        alert("Please enter the Product title.");
        document.getElementById("title").focus();
    } else if (title.length > 70) {
        alert("Title must contain fewer than 70 characters.");
        document.getElementById("title").focus();
    } else if (theme == "0") {
        alert("Please select the Color Theme.");
        document.getElementById("theme").focus();
    } else if (colour == "0") {
        alert("Please select the Main Color.");
        document.getElementById("colour").focus();
    } else if (secondary.trim() === "") {
        alert("Please add the Secondary Color.");
        document.getElementById("secondary").focus();
    } else if (price.trim() === "") {
        alert("Please enter the Estimated Price.");
        document.getElementById("price").focus();
    } else if (!/^\d+$/.test(price)) {
        alert("Please enter a valid Price.");
        document.getElementById("price").focus();
    } else if (service.trim() === "") {
        alert("Please enter the Additional Service Charge.");
        document.getElementById("service").focus();
    } else if (!/^\d+$/.test(service)) {
        alert("Please enter a valid Service Charge.");
        document.getElementById("service").focus();
    } else if (domestic.trim() === "") {
        alert("Please enter the Domestic delivery cost.");
        document.getElementById("domestic").focus();
    } else if (!/^\d+$/.test(domestic)) {
        alert("Please enter a valid Domestic delivery cost.");
        document.getElementById("domestic").focus();
    } else if (world.trim() === "") {
        alert("Please enter the Out of country delivery cost.");
        document.getElementById("world").focus();
    } else if (!/^\d+$/.test(world)) {
        alert("Please enter a valid Out of country delivery cost.");
        document.getElementById("world").focus();
    } else if (description.trim() === "") {
        alert("Please enter the Product Description.");
        document.getElementById("description").focus();
    } else if (srsdoc.length > 100) {
        alert("Drive link must contain lower than 100 characters.");
        document.getElementById("srsdoc").focus();
    } else if (projectdoc.length > 100) {
        alert("Drive link must contain lower than 100 characters.");
        document.getElementById("projectdoc").focus();
    } else if (description.length > 600) {
        alert("Description must contain lower than 600 characters.");
        document.getElementById("description").focus();
    } else if (imagesCount === 0) {
        alert("Please select at least one image.");
        imageUploader.focus();
    } else {
        var form = new FormData();
        form.append("category", category);
        form.append("version", version);
        form.append("title", title);
        form.append("theme", theme);
        form.append("colour", colour);
        form.append("secondary", secondary);
        form.append("extra", extra);
        form.append("price", price);
        form.append("service", service);
        form.append("domestic", domestic);
        form.append("world", world);
        form.append("srsdoc", srsdoc);
        form.append("projectdoc", projectdoc);
        form.append("description", description);

        for (var i = 0; i < imagesCount; i++) {
            form.append("image" + i, imageUploader.files[i]);
        }

        var request = new XMLHttpRequest();
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                if (response == "New product added") {
                    alert(response);
                    window.location = "myProducts.php";
                } else {
                    alert(response);
                }
            }
        };
        request.open("POST", "addProductProcess.php", true);
        request.send(form);
    }
}
/*-- add product --*/

/*-- cart --*/
function addToCart(id) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            alert(response);
        }
    }

    request.open("GET", "addToCartProcess.php?id=" + id, true);
    request.send();

}


function changeQuantity(id) {
    var quantity = document.getElementById("quantity").value;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "Updated") {
                window.location.reload();
            } else {
                alert(response);
            }
        }
    }

    request.open("GET", "cartQtyUpdateProcess.php?quantity=" + quantity + "&id=" + id, true);
    request.send();

}

function deleteFromCart(id) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "Removed") {
                alert("Product removed from Cart.");
                window.location.reload();
            } else {
                alert(response);
            }
        }
    }

    request.open("GET", "deleteFromCartProcess.php?id=" + id, true);
    request.send();

}

function additionalServiceRequest(id) {
    var servicerequest = document.getElementById("servicerequest").checked ? 1 : 0;
    var form = new FormData();
    form.append("servicerequest", servicerequest);

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            if (response == "Updated") {
                window.location.reload();
            } else {
                alert(response);
            }
        }
    }

    request.open("GET", "additionalServiceRequest.php?servicerequest=" + servicerequest + "&id=" + id, true);
    request.send(form); // Send the form data with the request
}


function addToCart(id) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            alert(response);
        }
    }

    request.open("GET", "addToCartProcess.php?id=" + id, true);
    request.send();

}
/*-- cart --*/

/*-- watchlist --*/
function addToWatchlist(id) {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            alert(response);
        }
    }

    request.open("GET", "addToWatchlistProcess.php?id=" + id, true);
    request.send();
}

function deleteFromWatchlist(id) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "Removed") {
                alert("Product removed.");
                window.location.reload();
            } else {
                alert(response);
            }
        }
    }

    request.open("GET", "deleteFromWatchlistProcess.php?id=" + id, true);
    request.send();

}
/*-- watchlist --*/

/*-- single product view --*/
function loadMainImg(id) {
    var sample_img = document.getElementById("productImg" + id).src;
    var main_img = document.getElementById("mainImg");

    main_img.style.backgroundImage = "url(" + sample_img + ")";
}

function saveInvoice(id) {

    var quantity = document.getElementById("quantity").value;
    var amount = document.getElementById("amount").value;
    if (quantity.trim() === "") {
        alert("Please select item Quantity.");
        quantity.focus();
    }
    var request = new FormData();
    request.append("id", id);
    request.append("mail", mail);
    request.append("amount", amount);
    request.append("quantity", quantity);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "1") {

                window.location = "invoice.php?id=" + orderId;

            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "saveOrderProcess.php", true);
    r.send(f);

}

function payNow(id) {
    var quantity = document.getElementById("quantity").value;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4) {
            if (request.status == 200) {
                var responseText = request.responseText;

                if (responseText == 1) {
                    alert("Please login.");
                    window.location = "index.php";
                } else if (responseText == 2) {
                    alert("Please Update your profile");
                    window.location = "userProfile.php";
                } else {
                    var obj = JSON.parse(responseText);

                    var mail = obj["user_email"];
                    var amount = obj["amount"];

                    // completed.
                    payhere.onCompleted = function onCompleted(orderId) {
                        console.log("Payment completed. OrderID:" + orderId);
                        saveOrder(orderId, id, mail, amount, quantity);
                        // validate 
                    };

                    // Payment closed
                    payhere.onDismissed = function onDismissed() { 
                        console.log("Payment dismissed");
                    };

                    // Error code
                    payhere.onError = function onError(error) {
                        console.log("Error:" + error);
                    };

                    // Payment variables
                    var payment = {
                        "sandbox": true,
                        "merchant_id": "1227383",    // Merchant ID
                        "return_url": "http://localhost/oralagz/singleProductView.php?id=" + id,     // Important
                        "cancel_url": "http://localhost/oralagz/singleProductView.php?id=" + id,     // Important
                        "notify_url": "http://sample.com/notify",
                        "order_id": obj["id"],
                        "items": obj["item"],
                        "amount": amount,
                        "currency": "LKR",
                        "hash": obj["hash"], // *Replace with generated hash retrieved from backend
                        "first_name": obj["first_name"],
                        "last_name": obj["last_name"],
                        "email": mail,
                        "phone": obj["mobile"],
                        "address": obj["address"],
                        "city": obj["city"],
                        "country": "Sri Lanka",
                        "delivery_address": obj["address"],
                        "delivery_city": obj["city"],
                        "delivery_country": "Sri Lanka",
                        "custom_1": "",
                        "custom_2": ""
                    };

                    payhere.startPayment(payment);
                }
            } else {
                console.log("Error: " + request.status);
            }
        }
    };

    request.open("GET", "buyNowProcess.php?id=" + id + "&quantity=" + quantity, true);
    request.send();
}
/*-- single product view --*/

/*-- Developer Sign in --*/
var admin;
function developerVerification() {

    var email = document.getElementById("email");

    var form = new FormData();
    form.append("email", email.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "Success") {
                alert("Please take a look at your email to find the VERIFICATION CODE.");
                var adminVerificationModal = document.getElementById("verificationModal");
                admin = new bootstrap.Modal(adminVerificationModal);
                admin.show();
            } else if (response == "Please activate your developer account.") {
                alert("Please activate your developer account.");
                window.location = "userProfile.php";
                document.getElementById("portfolio").focus;
            } else {
                alert(response);
            }
        }
    }

    request.open("POST", "developerVerificationProcess.php", true);
    request.send(form);

}

function verify() {

    var verification = document.getElementById("verification");

    var form = new FormData();
    form.append("verification", verification.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "success") {
                admin.hide();
                window.location = "developerHome.php";
            } else {
                alert(response);
            }

        }
    }

    request.open("POST", "developerVerifyProcess.php", true);
    request.send(form);

}
/*-- Developer Sign in --*/

/*-- manage products --*/
function removeProduct(id) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            alert(response);
            window.location.reload();
        }
    }

    request.open("GET", "productRemoveProcess.php?id=" + id, true);
    request.send();

}

/*-- manage products --*/

/*-- update products --*/
function sendId(id) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;

            if (response == "Success") {
                window.location = "updateProduct.php";
            } else {
                alert(response);
            }
        }
    }

    request.open("GET", "sendIdProcess.php?id=" + id, true);
    request.send();

}

function updateProduct(id) {

    var category = document.getElementById("category").value;
    var version = document.getElementById("version").value;
    var title = document.getElementById("title").value;
    var theme = document.getElementById("theme").value;
    var colour = document.getElementById("colour").value;
    var secondary = document.getElementById("secondary").value;
    var extra = document.getElementById("extra").value;
    var service = document.getElementById("service").value;
    var domestic = document.getElementById("domestic").value;
    var world = document.getElementById("world").value;
    var srsdoc = document.getElementById("srsdoc").value;
    var projectdoc = document.getElementById("projectdoc").value;
    var description = document.getElementById("description").value;


    var images = document.getElementById("imageuploader");
    var imagesCount = images.files.length;

    if (version.trim() === "") {
        alert("Please enter the Version.");
        document.getElementById("version").focus();
    } else if (!/^v_\d+\.\d+\.\d+$/.test(version)) {
        alert("Version must start with 'v_' and follow the format 'v_major.minor.patch'.");
        document.getElementById("version").focus();
    } else if (version.length > 10) {
        alert("Version must contain fewer than 10 characters.");
        document.getElementById("version").focus();
    } else if (theme == "0") {
        alert("Please select the Color Theme.");
        document.getElementById("theme").focus();
        return;
    } else if (colour == "0") {
        alert("Please select the Main Color.");
        document.getElementById("colour").focus();
        return;
    } else if (secondary.trim() === "") {
        alert("Please add the Secondary Color.");
        document.getElementById("secondary").focus();
        return;
    } else if (service.trim() === "") {
        alert("Please enter the Additional Service Charge.");
        document.getElementById("service").focus();
        return;
    } else if (!/^\d+$/.test(service)) {
        alert("Please enter a valid Service Charge.");
        document.getElementById("service").focus();
        return;
    } else if (domestic.trim() === "") {
        alert("Please enter the Domestic delivery cost.");
        document.getElementById("domestic").focus();
        return;
    } else if (!/^\d+$/.test(domestic)) {
        alert("Please enter a valid Domestic delivery cost.");
        document.getElementById("domestic").focus();
        return;
    } else if (world.trim() === "") {
        alert("Please enter the Out of country delivery cost.");
        document.getElementById("world").focus();
        return;
    } else if (!/^\d+$/.test(world)) {
        alert("Please enter a valid Out of country delivery cost.");
        document.getElementById("world").focus();
        return;
    } else if (description.trim() === "") {
        alert("Please enter the Product Description.");
        document.getElementById("description").focus();
        return;
    } else if (srsdoc.length > 100) {
        alert("Drive link must contain fewer than 100 characters.");
        document.getElementById("srsdoc").focus();
        return;
    } else if (projectdoc.length > 100) {
        alert("Drive link must contain fewer than 100 characters.");
        document.getElementById("projectdoc").focus();
        return;
    } else if (description.length > 600) {
        alert("Description must contain fewer than 600 characters.");
        document.getElementById("description").focus();
        return;
    } else if (imagesCount === 0) {
        alert("Please select at least one image.");
        imageUploader.focus();
        return;
    } else {
        var form = new FormData();
        form.append("category", category);
        form.append("title", title);
        form.append("version", version);
        form.append("theme", theme);
        form.append("colour", colour);
        form.append("secondary", secondary);
        form.append("extra", extra);
        form.append("service", service);
        form.append("domestic", domestic);
        form.append("world", world);
        form.append("srsdoc", srsdoc);
        form.append("projectdoc", projectdoc);
        form.append("description", description);

        for (var x = 0; x < imagesCount; x++) { // Use imagesCount instead of file_count
            form.append("image" + x, images.files[x]); // Use "image" + x as in PHP script
        }

        var request = new XMLHttpRequest();
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                if (response === "Product has been Updated.") {
                    alert(response);
                    window.location = "myProducts.php";
                } else {
                    alert(response);
                }
            }
        };

        request.open("POST", "updateProductProcess.php?product=" + id, true);
        request.send(form);
    }
}
/*-- update products --*/

/*-- purchases --*/
function saveFeedback(id) {

    var type;

    if (document.getElementById("type1").checked) {
        type = 1;
    } else if (document.getElementById("type2").checked) {
        type = 2;
    } else if (document.getElementById("type3").checked) {
        type = 3;
    }

    var feedback = document.getElementById("feed");

    var form = new FormData();
    form.append("pid", id);
    form.append("t", type);
    form.append("f", feedback.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "success") {
                alert("Feedback saved.");
                m.hide();
            } else {
                alert(response);
            }
        }
    }

    request.open("POST", "saveFeedbackProcess.php", true);
    request.send(form);

}

function deleteOrder(id) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "Removed") {
                alert("Deleted.");
                window.location.reload();
            } else {
                alert(response);
            }
        }
    }

    request.open("GET", "deleteOrderProcess.php?id=" + id, true);
    request.send();

}
/*-- purchases --*/

/*-- selling history --*/
function changeInvoiceStatus(id) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            if (response == "conformed") {
                window.location.reload();
            } else if (response == "packed") {
                window.location.reload();

            } else if (response == "outed") {
                window.location.reload();
            } else {
                alert(response = "delevered");
            }
        }
    }

    request.open("GET", "changeStatusProcess.php?id=" + id, true);
    request.send();

}

function searchInvoice() {
    var txt = document.getElementById("searchtxt").value;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            document.getElementById("viewArea").innerHTML = response;
        }
    }

    request.open("GET", "searchInvoiceProcess.php?id=" + txt, true);
    request.send();
}

function findsellings() {

    var from = document.getElementById("from").value;
    var to = document.getElementById("to").value;

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 & request.readyState == 4) {
            var response = request.responseText;
            document.getElementById("viewArea").innerHTML = response;
        }
    }

    request.open("GET", "findSellingsProcess.php?f=" + from + "&t=" + to, true);
    request.send();

}
/*-- selling history --*/

/*-- advanced search--*/
function advancedSearch(x) {

    var text = document.getElementById("text");
    var category = document.getElementById("category");
    var developer = document.getElementById("developer");
    var datefrom = document.getElementById("datepicker-from");
    var dateto = document.getElementById("datepicker-to");
    var theme = document.getElementById("theme");
    var color = document.getElementById("color");
    var pricefrom = document.getElementById("pricefrom");
    var priceto = document.getElementById("priceto");
    var sort = document.getElementById("sort");

    var form = new FormData();
    form.append("text", text.value);
    form.append("category", category.value);
    form.append("developer", developer.value);
    form.append("datefrom", datefrom.value);
    form.append("dateto", dateto.value);
    form.append("theme", theme.value);
    form.append("color", color.value);
    form.append("pricefrom", pricefrom.value);
    form.append("priceto", priceto.value);
    form.append("sort", sort.value);
    form.append("page", x);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            document.getElementById("view_area").innerHTML = response;
        }
    }

    request.open("POST", "advancedSearchProcess.php", true);
    request.send(form);

}
/*-- advanced search--*/
