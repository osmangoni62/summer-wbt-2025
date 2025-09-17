<?php
$host = "localhost";
$user = "root";   
$pass = "";       


$conn = new mysqli($host, $user, $pass);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql = "CREATE DATABASE IF NOT EXISTS product_db";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully (or already exists)<br>";
} else {
    echo "Error creating database: " . $conn->error;
}


$conn->select_db("product_db");


$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    buying_price DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    display ENUM('Yes','No') DEFAULT 'No'
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'products' created successfully (or already exists)";
} else {
    echo "Error creating table: " . $conn->error;
}


?>