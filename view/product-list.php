<?php
require_once __DIR__ . "/../auth.php";
// requireLogin();
require_once __DIR__ . "/../Model/product-model.php";

$products = getProducts();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | ORM - Online Restaurant Management</title>
    <link rel="stylesheet" href="../assets/maraz.css">
    <link rel="icon" href="../assets/logo.jpg" type="image/x-icon">
</head>

<body>
    <audio src="../assets/audio.wav" id="audio"></audio>
    <div id="notification-box" class="notification"></div>
    <header class="header">
        <div>
            <a href="dashboard.html" class="logo">
                <h2>Online Restaurant <br><span>Management</span></h2>
            </a>
        </div>
        <nav class="header-btn">
            <a href="dashboard.html" class="btn text-primary">Dashboard</a>
            <a href="user-management.html" class="btn text-primary">Users</a>
            <a href="category-list.php" class="btn text-primary">Categories</a>
            <a href="product-list.php" class="btn text-primary active">Products</a>
            <a href="index.html" class="btn text-danger">Logout</a>
        </nav>
    </header>

    <section class="categories">
        <div class="container">
            <div class="container-header">
                <h1 class="text-center">Products</h1>
            </div>

            <div class="top-bar">
                <a href="product-add.php" class="btn text-primary">Add Product</a>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php foreach ($products as $index => $product) { ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <?php if ($product["image"] !== "") { ?>
                            <img src="../Uploads/<?= e($product["image"]) ?>" alt="<?= e($product["name"]) ?>" class="product-thumb">
                            <?php } else { ?>
                            No image
                            <?php } ?>
                        </td>
                        <td><?= e($product["name"]) ?></td>
                        <td><?= e($product["category_name"]) ?></td>
                        <td>$<?= e($product["price"]) ?></td>
                        <td><?= e(ucfirst($product["status"])) ?></td>
                        <td>
                            <a href="product-view.php?id=<?= e($product["id"]) ?>" class="btn text-success">View</a>
                            <a href="product-update.php?id=<?= e($product["id"]) ?>" class="btn text-primary">Update</a>
                            <button type="button" onclick="deleteProduct(<?= (int) $product["id"] ?>)" class="btn text-danger delete-btn">Delete</button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div class="text-center mt-2">
                <button type="button" id="load-more" onclick="loadMoreRows()" class="btn text-dark">Load More +</button>
            </div>
        </div>
    </section>

    <script src="../assets/maraz.js"></script>
    <script src="../assets/product-script.js"></script>
</body>

</html>
