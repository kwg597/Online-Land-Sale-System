<?php

session_start();

if (isset($_GET["status"])) {
    echo '<script>
    setTimeout(function() {
        alert("' . $_GET["status"] . '");
    }, 1000); </script>';
}

if (!isset($_SESSION['buyer']) && !isset($_SESSION['owner'])) {
    header("location: ./login.php");
    exit();
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Home</title>
    <link rel="stylesheet" href="./css/SignUp.css">
</head>

<body>
    <div class="main">
        <?php include_once "./include/navbar.php"; ?>

        <center>
            <?php

            if (isset($_SESSION['buyer'])) {
                ?>
                <h1>Welcome back Buyer <?php echo $_SESSION['buyer']['name']; ?> !</h1>
                <?php
            } elseif ($_SESSION['owner']) {
                ?>
                <h1>Welcome back Seller <?php echo $_SESSION['owner']['name']; ?> !</h1>
                <?php
            }

            ?>
        </center>
    </div>


</body>

</html>