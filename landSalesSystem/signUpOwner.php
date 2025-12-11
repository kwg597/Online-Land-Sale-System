<?php

require "processes/DB.php";

if (isset($_GET["status"])) {
    echo '<script>
    setTimeout(function() {
        alert("' . $_GET["status"] . '");
    }, 1000); </script>';
}

$q1 = "SELECT * FROM `propertytypes`";
$rs1 = $conn->query($q1);
$n1 = $rs1->num_rows;

?>
<!DOCTYPE html>
<html>

<head>
    <title>SignUp - Land Owner</title>
    <link rel="stylesheet" href="./css/SignUp.css">
</head>

<body>
    <div class="main">

        <?php include_once "./include/navbar.php"; ?>

        <section>
            <div class="container">
                <h1>Sign Up as a Land Owner</h1>
                <form action="./processes/ownerRegisterProcess.php" method="post">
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

                        <div class="form-group">
                            <label for="nic">National ID:</label>
                            <input type="text" id="nic" placeholder="Enter your NIC" name="nic" required>
                        </div>

                        <div class="form-group">
                            <label for="propertyType">Property Type:</label>
                            <select id="propertyType" name="propertyType" required style="width:200px;">
                                <?php
                                for ($i = 0; $i < $n1; $i++) {
                                    $d1 = $rs1->fetch_assoc();
                                    ?>
                                    <option value="<?php echo $d1["propertyTypeId"]; ?>"><?php echo $d1["propertyType"]; ?>
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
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
                        <p>SignUp as a Buyer &nbsp; <a href="signUpBuyer.php">SignUp</a></p>
                    </div>
                </form>
            </div>

        </section>
    </div>

</body>

</html>