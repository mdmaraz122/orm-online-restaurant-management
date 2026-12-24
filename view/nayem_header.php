<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Restaurant</title>
    <link rel="stylesheet" href="../assets/nayem_style.css">
    <link rel="stylesheet" href="../assets/nayem_assets_style.css">
    <link rel="stylesheet" href="../assets/nayem_module.css">
    <script src="../assets/nayem_validation.js" defer></script>
</head>
<body>
<nav>
    <strong>🍽️ Online Restaurant</strong>
    <a href="nayem_index.html">Home</a>
    <a href="nayem_menu.html">Menu</a>
    <a href="nayem_cart.html">Cart</a>
    <a href="nayem_contact.php">Contact</a>
    <?php if (!isset($_SESSION["LoggedInId"])) { ?>
        <a href="nayem_register.php">Registration</a>
    <?php } ?>
    <?php if (($_SESSION["Role"] ?? "") === "admin") { ?>
        <a href="nayem_dashboard.php">Customer Management</a>
    <?php } ?>
    <?php if (($showLogout ?? false) && isset($_SESSION["LoggedInId"])) { ?>
        <form action="../Controller/nayem_logout.php" method="post">
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
            <button type="submit">Logout</button>
        </form>
    <?php } ?>
</nav>
<main>
