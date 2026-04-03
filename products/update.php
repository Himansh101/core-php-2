<?php


require_once 'Product.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: product_grid.php");
    exit;
}


if (!isset($_POST['product']) || empty($_POST['product'])) {
    echo "Invalid data.";
    exit;
}

if (empty($_POST['product']['product_id'])) {
    echo "Product ID missing.";
    exit;
}

$product = new Product();

foreach ($_POST['product'] as $key => $value) {
    $product->value($key, $value);
}

if ($product->save()) {
    header("Location: product_grid.php");
    exit;
} else {
    echo "Update failed.";
}