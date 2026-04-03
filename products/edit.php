<?php

require_once 'Product.php';

// CHECK ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: product_grid.php");
    exit;
}

$id = (int)$_GET['id'];

// CREATE OBJECT
$product = new Product();

// LOAD DATA
if (!$product->load($id)) {
    echo "Product not found.";
    exit;
}

// LOAD FORM UI
include 'product_form.php';