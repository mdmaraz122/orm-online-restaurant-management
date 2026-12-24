<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/product-model.php";

$product = getProductById((int) ($_GET["id"] ?? 0));
if (!$product) {
    header("Location: product-list.php");
    exit;
}
$categories = getProductCategories($product["category_id"]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product | ORM - Online Restaurant Management</title>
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
                <h1 class="text-center">Update Product</h1>
            </div>

            <div class="text-right">
                <a href="product-list.php" class="btn text-primary">Back to Products</a>
            </div>

            <form id="product-form" enctype="multipart/form-data" onsubmit="return updateProduct()" novalidate>
                <input type="hidden" name="id" value="<?= e($product["id"]) ?>">

                <div class="form-group">
                    <label for="name">Product Name <span class="txt-danger">*</span></label>
                    <input type="text" id="name" name="name" maxlength="150" value="<?= e($product["name"]) ?>" placeholder="Enter product name">
                    <span class="error-msg" id="name-error"></span>
                </div>

                <div class="form-group">
                    <label for="category_id">Category <span class="txt-danger">*</span></label>
                    <select id="category_id" name="category_id">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category) { ?>
                        <option value="<?= e($category["id"]) ?>"<?= $category["id"] == $product["category_id"] ? " selected" : "" ?>><?= e($category["name"]) ?></option>
                        <?php } ?>
                    </select>
                    <span class="error-msg" id="category_id-error"></span>
                </div>

                <div class="form-group">
                    <label for="price">Price ($) <span class="txt-danger">*</span></label>
                    <input type="text" inputmode="decimal" id="price" name="price" value="<?= e($product["price"]) ?>" placeholder="Enter price">
                    <span class="error-msg" id="price-error"></span>
                </div>

                <div class="form-group">
                    <label for="image">New Image (optional, JPG/PNG, max 2 MB)</label>
                    <?php if ($product["image"] !== "") { ?>
                    <img src="../Uploads/<?= e($product["image"]) ?>" alt="Current image" class="product-photo">
                    <?php } ?>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png">
                    <span class="error-msg" id="image-error"></span>
                </div>

                <div class="form-group">
                    <label for="status">Status <span class="txt-danger">*</span></label>
                    <select id="status" name="status">
                        <option value="">Select Status</option>
                        <option value="active"<?= $product["status"] === "active" ? " selected" : "" ?>>Active</option>
                        <option value="inactive"<?= $product["status"] === "inactive" ? " selected" : "" ?>>Inactive</option>
                    </select>
                    <span class="error-msg" id="status-error"></span>
                </div>

                <button type="submit" class="btn text-primary btn-full">Update Product</button>
            </form>
        </div>
    </section>

    <script src="../assets/maraz.js"></script>
    <script src="../assets/product-script.js"></script>
</body>

</html>
