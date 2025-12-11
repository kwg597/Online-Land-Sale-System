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
    <title>Login</title>
    <link rel="stylesheet" href="./css/SignUp.css">
</head>

<body>
    <div class="main">
        <?php include_once "./include/navbar.php"; ?>

        <section>
            <div class="container">
                <h1>Login</h1>
                <form action="./processes/loginProcess.php" method="post">
                    <div class="userDetails">

                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" placeholder="Enter your Email" name="email" required>
                        </div>
                        <br>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" id="pass1" placeholder="Enter your password" name="password"
                                maxlength="8" required>
                        </div>

                    </div>
                    <br>

                    <div>
                        <button name="submit" type="submit">Login</button>
                    </div>
                    <br>

                    <div class="register-link">
                        <p>SignUp as a Buyer &nbsp; <a href="signUpOwner.php">SignUp</a></p>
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