<?php

$host="Localhost";
$username="root";
$password="";
$dbname="ecommerce_db";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // echo "Database Connected Successfully!";
} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}

?>
