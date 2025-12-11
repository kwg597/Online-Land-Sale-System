<?php

require "db.php";

if (isset($_POST["submit"])) {
    $email = $_POST["email"];
    $pwd = $_POST["password"];

    if (
        empty($_POST["email"]) || empty($_POST["password"])
    ) {
        header("location: ../logIn.php?status=Fill All Fields !");
        exit();
    } else {

        $q1 = "SELECT * FROM `buyer` WHERE `email`='" . $email . "' AND `password`='" . $pwd . "'";
        $rs1 = $conn->query($q1);
        $n1 = $rs1->num_rows;
        $d1 = $rs1->fetch_assoc();

        $q2 = "SELECT * FROM `owner` WHERE `email`='" . $email . "' AND `password`='" . $pwd . "'";
        $rs2 = $conn->query($q2);
        $n2 = $rs2->num_rows;
        $d2 = $rs2->fetch_assoc();

        $conn->close();

        if ($n1 >= 1) {

            if (isset($_SESSION["buyer"])) {
                header("location: ../index.php");
                exit();
            } else {
                $_SESSION["buyer"] = $d1;
                header("location: ../index.php");
                exit();
            }

        } else if ($n2 >= 1) {

            if (isset($_SESSION["owner"])) {
                header("location: ../index.php");
                exit();
            } else {
                $_SESSION["owner"] = $d2;
                header("location: ../index.php");
                exit();
            }

        } else {
            header("location: ../logIn.php?status=Invalid Email or Password !");
            exit();
        }
    }
} else {
    header("location: ../logIn.php");
    exit();
}
