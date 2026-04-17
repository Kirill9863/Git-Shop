<?php
require '../config.php';

$id = $_GET['id'];

$conn->query("DELETE FROM products WHERE id=$id");

header("Location: ../admin/CRUD.php");
exit;
