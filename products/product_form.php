<?php
include "Product.php";

$product = new Product();

// LOAD product if editing (id passed via GET)
if (isset($_GET['id'])) {
    $product->load($_GET['id']);
}

// SAVE
if (isset($_POST['save'])) {

    $data = $_POST['product'];

    foreach ($data as $key => $value) {
        $product->value($key, $value);
    }

    if ($product->save()) {
        header("Location: product_grid.php");
        exit;
    } else {
        echo "Error saving data.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Product Form</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

    <?php include __DIR__ . '/../navbar.php'; ?>

    <div class="container mt-5">

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4><?= $product->value('product_id') ? 'Edit Product' : 'New Product' ?></h4>
            </div>

            <div class="card-body">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST" action="<?= $product->value('product_id') ? 'update.php' : 'insert.php' ?>">
                    <input type="hidden" name="product[product_id]" value="<?= $product->value('product_id') ?>">

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="product[name]" class="form-control"
                            value="<?= $product->value('name') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="product[quantity]" class="form-control"
                            value="<?= $product->value('quantity') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="text" name="product[price]" class="form-control"
                            value="<?= $product->value('price') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="product[description]" class="form-control"><?= $product->value('description') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="product[status]" class="form-select">
                            <option value="1" <?= $product->value('status') == 1 ? 'selected' : '' ?>>Enabled</option>
                            <option value="2" <?= $product->value('status') == 2 ? 'selected' : '' ?>>Disabled</option>
                        </select>
                    </div>

                    <button type="submit" name="save" class="btn btn-success">Save</button>
                    <a href="product_grid.php" class="btn btn-secondary">Cancel</a>

                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>