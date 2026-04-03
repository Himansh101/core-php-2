<?php
include "Product.php";

$product = new Product();
$products = $product->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Product Grid</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

    <?php include __DIR__ . '/../navbar.php'; ?>

    <div class="container mt-5">

        <h2 class="mb-4">Product List</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="delete.php">

            <div class="mb-3">
                <button type="submit" name="delete" class="btn btn-danger">Delete</button>
                <a href="product_form.php" class="btn btn-primary">New</a>
            </div>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>
                            <input type="checkbox" onclick="toggleAll(this)">
                        </th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($products): ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="ids[]" value="<?= $p['product_id'] ?>">
                                </td>
                                <td><?= $p['product_id'] ?></td>
                                <td><?= $p['name'] ?></td>
                                <td><?= $p['quantity'] ?></td>
                                <td><?= $p['price'] ?></td>
                                <td><?= $p['description'] ?></td>
                                <td>
                                    <?= $p['status'] == 1 ?
                                        '<span class="badge bg-success">Enabled</span>' :
                                        '<span class="badge bg-secondary">Disabled</span>' ?>
                                </td>
                                <td><?= $p['created_date'] ?></td>
                                <td><?= $p['updated_date'] ?></td>
                                <td>
                                    <a href="product_form.php?id=<?= $p['product_id'] ?>"
                                        class="btn btn-sm btn-warning">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-3">No products found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </form>
    </div>

    <script>
        function toggleAll(source) {
            let checkboxes = document.getElementsByName('ids[]');
            for (let cb of checkboxes) {
                cb.checked = source.checked;
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>