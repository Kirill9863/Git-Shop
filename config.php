<?php
    $conn = new mysqli(
        "localhost",
        "root",
        "0907",
        "electronic_shop"
);



$result = $conn->query("SELECT * FROM products");
$products = $result->fetch_all(MYSQLI_ASSOC);

?>