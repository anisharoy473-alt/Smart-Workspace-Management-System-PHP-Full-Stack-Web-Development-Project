<?php

session_start();

$host = "localhost";
$dbname = "travarsa_cubicle";
$username = "root";
$password = "";

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch(PDOException $e) {

    die("Database connection failed.");

}

function checkAdmin() {

    if(!isset($_SESSION['admin_id'])) {

        header("Location: login.php");
        exit();

    }

}

?>