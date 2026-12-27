<?php
require_once __DIR__ . "/../auth.php";
//requireLogin();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category | ORM - Online Restaurant Management</title>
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
                <h1 class="text-center">Add Category</h1>
            </div>

            <div class="text-right">
                <a href="category-list.php" class="btn text-primary">Back to Categories</a>
            </div>

            <form id="category-form" onsubmit="return createCategory()" novalidate>
                <div class="form-group">
                    <label for="name">Category Name <span class="txt-danger">*</span></label>
                    <input type="text" id="name" name="name" maxlength="100" placeholder="Enter category name">
                    <span class="error-msg" id="name-error"></span>
                </div>

                <div class="form-group">
                    <label for="status">Status <span class="txt-danger">*</span></label>
                    <select id="status" name="status">
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <span class="error-msg" id="status-error"></span>
                </div>

                <button type="submit" class="btn text-primary btn-full">Add Category</button>
            </form>
        </div>
    </section>

    <script src="../assets/maraz.js"></script>
    <script src="../assets/category-script.js"></script>
</body>

</html>
