<?php

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Admin.php";

requireLogin();
requireAdmin();

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);

if (!$id || $id == $_SESSION["admin_id"]) {
    die("Invalid staff ID.");
}

$staff = getStaffById($id);

if (!$staff) {
    die("Staff not found.");
}

if (empty($_SESSION["staff_csrf"])) {
    $_SESSION["staff_csrf"] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Staff</title>
    <link rel="stylesheet" href="../assets/dashboard.css?v=4">
</head>

<body>

    <header class="topbar">
        <h1>Restaurant Admin</h1>
    </header>

    <div class="edit-container">

        <h2>Edit Staff Information</h2>

        <form method="POST"
              action="../Controller/update.php">

            <input type="hidden" name="id"
                   value="<?php echo e($staff["id"]); ?>">

            <input type="hidden" name="csrf"
                   value="<?php echo e($_SESSION["staff_csrf"]); ?>">

            <label for="name">Full Name</label>

            <input type="text" id="name" name="name"
                   value="<?php echo e($staff["name"]); ?>"
                   required>


            <label for="email">Email</label>

            <input type="email" id="email" name="email"
                   value="<?php echo e($staff["email"]); ?>"
                   required>


            <label for="phone">Phone Number</label>

            <input type="text" id="phone" name="phone"
                   value="<?php echo e($staff["phone"]); ?>"
                   required>


            <label for="role">Role</label>

            <select id="role" name="role" required>

                <option value="Manager"
                    <?php if ($staff["role"] == "Manager") echo "selected"; ?>>
                    Manager
                </option>

                <option value="Cashier"
                    <?php if ($staff["role"] == "Cashier") echo "selected"; ?>>
                    Cashier
                </option>

                <option value="Head Chef"
                    <?php if ($staff["role"] == "Head Chef") echo "selected"; ?>>
                    Head Chef
                </option>

            </select>


            <label for="gender">Gender</label>

            <select id="gender" name="gender" required>

                <option value="male"
                    <?php if ($staff["gender"] == "male") echo "selected"; ?>>
                    Male
                </option>

                <option value="female"
                    <?php if ($staff["gender"] == "female") echo "selected"; ?>>
                    Female
                </option>

            </select>

            <button type="submit" class="edit-btn">
                Update Staff
            </button>

            <a href="dashboard.php" class="cancel-btn">
                Cancel
            </a>

        </form>

    </div>

</body>

</html>