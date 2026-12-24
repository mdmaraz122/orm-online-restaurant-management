<?php
// view/user_management.php — User Management (MVC View)

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/User.php";

requireLogin();

if (!isset($_SESSION["csrf_token"]) || !is_string($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION["csrf_token"];

// Read and clear flash messages (PRG pattern)
$errors   = $_SESSION["user_errors"] ?? [];
$old      = $_SESSION["user_old"] ?? [];
$formMode = $_SESSION["user_form_mode"] ?? "add";
$success  = $_SESSION["user_success"] ?? "";
unset($_SESSION["user_errors"], $_SESSION["user_old"], $_SESSION["user_form_mode"], $_SESSION["user_success"]);

$isEdit    = ($formMode === "update" && (int) ($old["id"] ?? 0) > 0);
$editId    = $isEdit ? (int) $old["id"] : 0;
$oldName   = (string) ($old["name"] ?? "");
$oldEmail  = (string) ($old["email"] ?? "");
$oldPhone  = (string) ($old["phone"] ?? "");
$oldRole   = (string) ($old["role"] ?? "Manager");
$oldGender = (string) ($old["gender"] ?? "male");
$oldStatus = (string) ($old["status"] ?? "active");

$users = getAllUsers();
$currentAdminId = (int) ($_SESSION["admin_id"] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>
    <link rel="stylesheet" href="../assets/user_contact.css">
</head>
<body>
    <h1>Online Restaurant Management</h1>
    <div class="nav-bar">
        <a href="dashboard.html">Dashboard</a>
        <a href="user_management.php" class="active">User Management</a>
        <a href="contact_management.php">Contact Messages</a>
    </div>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success"><?= e((string) $success) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors["general"])): ?>
        <div class="alert alert-error"><?= e((string) $errors["general"]) ?></div>
    <?php endif; ?>

    <form id="userForm" action="../Controller/user_controller.php" method="post" novalidate onsubmit="return validateUserForm()">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" id="userAction" name="action" value="<?= $isEdit ? "update" : "add" ?>">
        <input type="hidden" id="userId" name="id" value="<?= e((string) $editId) ?>">

        <fieldset>
            <legend id="userLegend"><?= $isEdit ? "Edit User (#" . e((string) $editId) . ")" : "Add User" ?></legend>
            <table>
                <tr>
                    <td style="width: 190px;"><label for="username">Full Name:</label></td>
                    <td>
                        <input type="text" id="username" name="name" value="<?= e($oldName) ?>" placeholder="Enter Full Name">
                        <span class="field-error" id="errName"><?= e((string) ($errors["name"] ?? "")) ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="email">Email Address:</label></td>
                    <td>
                        <input type="email" id="email" name="email" value="<?= e($oldEmail) ?>" placeholder="Enter Email">
                        <span class="form-hint" id="emailCheckMsg"></span>
                        <span class="field-error" id="errEmail"><?= e((string) ($errors["email"] ?? "")) ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="phone">Phone Number:</label></td>
                    <td>
                        <input type="text" id="phone" name="phone" value="<?= e($oldPhone) ?>" placeholder="e.g. +880 1711-000000">
                        <span class="field-error" id="errPhone"><?= e((string) ($errors["phone"] ?? "")) ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="userrole">User Role:</label></td>
                    <td>
                        <select id="userrole" name="role">
                            <option value="Manager" <?= $oldRole === "Manager" ? "selected" : "" ?>>Manager</option>
                            <option value="Cashier" <?= $oldRole === "Cashier" ? "selected" : "" ?>>Cashier</option>
                            <option value="Head Chef" <?= $oldRole === "Head Chef" ? "selected" : "" ?>>Head Chef</option>
                        </select>
                        <span class="field-error" id="errRole"><?= e((string) ($errors["role"] ?? "")) ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="gender">Gender:</label></td>
                    <td>
                        <select id="gender" name="gender">
                            <option value="male" <?= $oldGender === "male" ? "selected" : "" ?>>Male</option>
                            <option value="female" <?= $oldGender === "female" ? "selected" : "" ?>>Female</option>
                        </select>
                        <span class="field-error" id="errGender"><?= e((string) ($errors["gender"] ?? "")) ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="userstatus">Status:</label></td>
                    <td>
                        <select id="userstatus" name="status">
                            <option value="active" <?= $oldStatus === "active" ? "selected" : "" ?>>Active</option>
                            <option value="inactive" <?= $oldStatus === "inactive" ? "selected" : "" ?>>Inactive</option>
                        </select>
                        <span class="field-error" id="errStatus"><?= e((string) ($errors["status"] ?? "")) ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password" placeholder="Enter password" autocomplete="new-password">
                        <span class="form-hint" id="passwordHint">
                            <?= $isEdit ? "Leave blank to keep current password (min 6 characters if changing)." : "Required for new user (6 to 100 characters)." ?>
                        </span>
                        <span class="field-error" id="errPassword"><?= e((string) ($errors["password"] ?? "")) ?></span>
                    </td>
                </tr>

                <tr>
                    <td></td>
                    <td>
                        <button type="submit" id="userSubmitBtn"><?= $isEdit ? "Update User" : "Add User" ?></button>
                        <button type="button" class="btn-secondary" onclick="resetUserForm()">Clear / Cancel</button>
                    </td>
                </tr>
            </table>

            <p id="formMessage"></p>
        </fieldset>
    </form>

    <h2>User List</h2>

    <div class="search-box">
        <input type="text" id="userSearch" placeholder="Live search by name, email, phone, role, or status...">
        <span class="search-status" id="userSearchStatus"><?= count($users) ?> user(s)</span>
    </div>

    <div class="table-wrap">
        <table border="2" class="data-table" id="userTable" data-csrf="<?= e($csrfToken) ?>" data-current-id="<?= e((string) $currentAdminId) ?>">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="userTableBody">
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="8" class="empty-row">No users found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $row): ?>
                        <?php $rowStatus = (string) $row["status"]; ?>
                        <tr>
                            <td><?= e((string) $row["id"]) ?></td>
                            <td>
                                <?= e((string) $row["name"]) ?>
                                <?php if ($currentAdminId > 0 && (int) $row["id"] === $currentAdminId): ?>
                                    <span class="form-hint">(You)</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e((string) $row["email"]) ?></td>
                            <td><?= e((string) $row["phone"]) ?></td>
                            <td><?= e((string) $row["role"]) ?></td>
                            <td><?= e((string) $row["gender"]) ?></td>
                            <td>
                                <span class="badge badge-<?= $rowStatus === "active" ? "active" : "inactive" ?>">
                                    <?= e($rowStatus) ?>
                                </span>
                            </td>
                            <td class="action-cell">
                                <button
                                    type="button"
                                    onclick="editUser(this)"
                                    data-id="<?= e((string) $row["id"]) ?>"
                                    data-name="<?= e((string) $row["name"]) ?>"
                                    data-email="<?= e((string) $row["email"]) ?>"
                                    data-phone="<?= e((string) $row["phone"]) ?>"
                                    data-role="<?= e((string) $row["role"]) ?>"
                                    data-gender="<?= e((string) $row["gender"]) ?>"
                                    data-status="<?= e($rowStatus) ?>"
                                >Edit</button>
                                <form action="../Controller/user_controller.php" method="post" class="inline-form" onsubmit="return confirmDeleteUser();">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e((string) $row["id"]) ?>">
                                    <button type="submit" class="btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="../assets/user_contact.js"></script>
</body>
</html>