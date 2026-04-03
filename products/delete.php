<?php

require_once 'Product.php';

$db = new Database();


if (isset($_POST['ids']) && !empty($_POST['ids'])) {

    // sanitize ids
    $ids = array_map('intval', $_POST['ids']);
    $ids = implode(",", $ids);

    $query = "DELETE FROM products WHERE product_id IN ($ids)";
    $db->delete($query);

    header("Location: product_grid.php");
    exit;
}


if (isset($_GET['id']) && !empty($_GET['id'])) {

    $id = (int)$_GET['id'];

    $query = "DELETE FROM products WHERE product_id = $id";
    $db->delete($query);

    header("Location: product_grid.php");
    exit;
}


echo "No items selected for deletion.";