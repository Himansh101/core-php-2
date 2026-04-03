<?php

require_once 'Product.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: product_grid.php");
    exit;
}

// VALIDATE DATA
if (!isset($_POST['product']) || empty($_POST['product'])) {
    echo "Invalid data.";
    exit;
}

// CREATE PRODUCT OBJECT
$product = new Product();

// SET DATA USING FOREACH (as you wanted)
foreach ($_POST['product'] as $key => $value) {
    $product->value($key, $value);
}

// SAVE (INSERT will happen automatically)
if ($product->save()) {
    header("Location: product_grid.php");
    exit;
} else {
    echo "Insert failed.";
}