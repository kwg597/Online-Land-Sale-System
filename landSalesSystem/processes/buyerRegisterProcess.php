<?php

require "db.php";

if (isset($_POST["submit"])) {

    $name = $_POST["name"];
    $mobile = $_POST["mobile"];
    $email = $_POST["email"];
    $pwd = $_POST["password"];
    $rePwd = $_POST["confirm_password"];

    if (
        empty($_POST["name"])
        || empty($_POST["mobile"])
        || empty($_POST["email"])
        || empty($_POST["password"])
        || empty($_POST["confirm_password"])
    ) {
        header("location: ../signUpBuyer.php?status=Fill All Fields !");
        exit();
    } else {

        $q1 = "SELECT * FROM `owner` WHERE email='" . $email . "'";
        $rs1 = $conn->query($q1);
        $n1 = $rs1->num_rows;

        $q2 = "SELECT * FROM `owner` WHERE mobile='" . $mobile . "'";
        $rs2 = $conn->query($q2);
        $n2 = $rs2->num_rows;

        $q3 = "SELECT * FROM `buyer` WHERE email='" . $email . "'";
        $rs3 = $conn->query($q3);
        $n3 = $rs3->num_rows;

        $q4 = "SELECT * FROM `buyer` WHERE mobile='" . $mobile . "'";
        $rs4 = $conn->query($q4);
        $n4 = $rs4->num_rows;

        if ($n1 >= 1 || $n3 >= 1) {
            header("location: ../signUpBuyer.php?status=This Email is Unavailable !");
            exit();
        }

        if ($n2 >= 1 || $n4 >= 1) {
            header("location: ../signUpBuyer.php?status=This Mobile Number is Unavailable !");
            exit();
        }

        if (strlen($name) < 3 || strlen($name) > 50) {
            header("location: ../signUpBuyer.php?status=Invalid Full Name !");
            exit();
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("location: ../signUpBuyer.php?status=Invalid Email !");
            exit();
        } elseif (strlen($pwd) < 8 || strlen($pwd) > 15) {
            header("location: ../signUpBuyer.php?status=Invalid Password !");
            exit();
        } elseif ($pwd != $rePwd) {
            header("location: ../signUpBuyer.php?status=Invalid Re Enter Password !");
            exit();
        } elseif (!preg_match("/07[0,1,2,4,5,6,7,8][0-9]{7}/", $mobile) || strlen($mobile) !== 10) {
            header("location: ../signUpBuyer.php?status=Invalid Mobile No !");
            exit();
        } else {

            $q1 = "INSERT INTO `buyer` (`name`,`mobile`,`email`,`password`) 
            VALUES ('" . $name . "','" . $mobile . "','" . $email . "','" . $pwd . "')";

            $rs1 = $conn->query($q1);
            $conn->close();

            header("location: ../logIn.php?status=Successfully Registered !");
            exit();
        }
    }
} else {
    header("location: ../signUpBuyer.php");
    exit();
}
