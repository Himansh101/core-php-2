<?php

require_once 'Product.php';

// CREATE EMPTY PRODUCT OBJECT
$product = new Product();

// OPTIONAL: set default values
$product->value('status', 1); // Enabled by default

// LOAD FORM UI
include 'product_form.php';