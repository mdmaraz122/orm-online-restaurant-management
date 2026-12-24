<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/product-model.php";

$product = getProductById((int) ($_GET["id"] ?? 0));
if (!$product) {
    header("Location: product-list.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product | ORM - Online Restaurant Management</title>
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
                <h1 class="text-center">View Product</h1>
            </div>

            <div class="text-right">
                <a href="product-list.php" class="btn text-primary">Back to Products</a>
            </div>

            <form>
                <?php if ($product["image"] !== "") { ?>
                <img src="../Uploads/<?= e($product["image"]) ?>" alt="<?= e($product["name"]) ?>" class="product-photo">
                <?php } ?>

                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" value="<?= e($product["name"]) ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" value="<?= e($product["category_name"]) ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="price">Price ($)</label>
                    <input type="text" id="price" value="<?= e($product["price"]) ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <input type="text" id="status" value="<?= e(ucfirst($product["status"])) ?>" readonly>
                </div>
            </form>
        </div>
    </section>

    <script src="../assets/maraz.js"></script>
    <script src="../assets/product-script.js"></script>
</body>

</html>
