<?php

require "db.php";

if (isset($_POST["submit"])) {

    $name = $_POST["name"];
    $mobile = $_POST["mobile"];
    $email = $_POST["email"];
    $pwd = $_POST["password"];
    $rePwd = $_POST["confirm_password"];
    $nic = $_POST["nic"];
    $propertyType = $_POST["propertyType"];

    if (
        empty($_POST["name"])
        || empty($_POST["mobile"])
        || empty($_POST["email"])
        || empty($_POST["password"])
        || empty($_POST["confirm_password"])
        || empty($_POST["nic"])
        || empty($_POST["propertyType"])
    ) {
        header("location: ../signUpOwner.php?status=Fill All Fields !");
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
            header("location: ../signUpOwner.php?status=This Email is Unavailable !");
            exit();
        }

        if ($n2 >= 1 || $n4 >= 1) {
            header("location: ../signUpOwner.php?status=This Mobile Number is Unavailable !");
            exit();
        }

        if (strlen($name) < 3 || strlen($name) > 50) {
            header("location: ../signUpOwner.php?status=Invalid Full Name !");
            exit();
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("location: ../signUpOwner.php?status=Invalid Email !");
            exit();
        } elseif (strlen($pwd) < 8 || strlen($pwd) > 15) {
            header("location: ../signUpOwner.php?status=Invalid Password !");
            exit();
        } elseif ($pwd != $rePwd) {
            header("location: ../signUpOwner.php?status=Invalid Re Enter Password !");
            exit();
        } elseif (!preg_match("/07[0,1,2,4,5,6,7,8][0-9]{7}/", $mobile) || strlen($mobile) !== 10) {
            header("location: ../signUpOwner.php?status=Invalid Mobile No !");
            exit();
        } elseif (strlen($nic) < 8 || strlen($nic) > 20) {
            header("location: ../signUpOwner.php?status=Invalid NIC Number !");
            exit();
        } else {

            $q1 = "INSERT INTO `owner` (`name`,`mobile`,`email`,`password`,`nic`,`propertyTypes_propertyTypesId`) 
            VALUES ('" . $name . "','" . $mobile . "','" . $email . "','" . $pwd . "','" . $nic . "','" . $propertyType . "')";

            $rs1 = $conn->query($q1);
            $conn->close();

            header("location: ../logIn.php?status=Successfully Registered !");
            exit();
        }
    }
} else {
    header("location: ../signUpOwner.php");
    exit();
}
