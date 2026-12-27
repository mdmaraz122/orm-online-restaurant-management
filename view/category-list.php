<?php
require_once __DIR__ . "/../auth.php";
// requireLogin();
require_once __DIR__ . "/../Model/category-model.php";

$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | ORM - Online Restaurant Management</title>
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
            <a href="category-list.php" class="btn text-primary active">Categories</a>
            <a href="product-list.php" class="btn text-primary">Products</a>
            <a href="index.html" class="btn text-danger">Logout</a>
        </nav>
    </header>

    <section class="categories">
        <div class="container">
            <div class="container-header">
                <h1 class="text-center">Categories</h1>
            </div>

            <div class="top-bar">
                <a href="category-add.php" class="btn text-primary">Add Category</a>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php foreach ($categories as $index => $category) { ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= e($category["name"]) ?></td>
                        <td><?= e(ucfirst($category["status"])) ?></td>
                        <td>
                            <a href="category-update.php?id=<?= e($category["id"]) ?>" class="btn text-primary">Update</a>
                            <button type="button" onclick="deleteCategory(<?= (int) $category["id"] ?>)" class="btn text-danger delete-btn">Delete</button>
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
    <script src="../assets/category-script.js"></script>
</body>

</html>
