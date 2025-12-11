<?php

require "processes/DB.php";

if (isset($_GET["status"])) {
    echo '<script>
    setTimeout(function() {
        alert("' . $_GET["status"] . '");
    }, 1000); </script>';
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>SignUp - Buyer</title>
    <link rel="stylesheet" href="./css/SignUp.css">
</head>

<body>
    <div class="main">
        <?php include_once "./include/navbar.php"; ?>

        <section>
            <div class="container">
                <h1>Sign Up as a Buyer</h1>
                <form action="./processes/buyerRegisterProcess.php" method="post">
                    <div class="userDetails">
                        <div class="form-group">
                            <label for="full-name">Full Name:</label>
                            <input type="text" id="full-name" placeholder="Enter your full name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" placeholder="Enter your Email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="last-name">Phone Number:</label>
                            <input type="text" id="number" placeholder="Enter your Phone Number" name="mobile"
                                maxlength="10" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" id="pass1" placeholder="Enter your password" name="password"
                                maxlength="8" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Confirm Password:</label>
                            <input type="password" id="pass2" placeholder="Confirm Your Password"
                                name="confirm_password" maxlength="8" required>
                        </div>

                    </div>
                    <br>

                    <div>
                        <button name="submit" type="submit">Register</button>
                    </div>
                    <br>
                    <div class="register-link">
                        <p>Already have an account &nbsp; <a href="logIn.php">Login</a></p>
                    </div>
                    <br>

                    <div class="register-link">
                        <p>SignUp as a Land Owner &nbsp; <a href="signUpOwner.php">SignUp</a></p>
                    </div>
                </form>
            </div>



        </section>

    </div>


</body>

</html>