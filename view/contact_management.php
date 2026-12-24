<?php
// view/contact_management.php — Contact Messages Management (MVC View)

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Contact.php";

requireLogin();

if (!isset($_SESSION["csrf_token"]) || !is_string($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION["csrf_token"];

// Read and clear flash messages (PRG pattern)
$errors  = $_SESSION["contact_errors"] ?? [];
$old     = $_SESSION["contact_old"] ?? [];
$success = $_SESSION["contact_success"] ?? "";
unset($_SESSION["contact_errors"], $_SESSION["contact_old"], $_SESSION["contact_success"]);

$oldId     = (int) ($old["id"] ?? 0);
$oldStatus = (string) ($old["status"] ?? "read");

$contacts = getAllContacts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Management</title>
    <link rel="stylesheet" href="../assets/user_contact.css">
</head>
<body>
    <h1>Online Restaurant Management</h1>
    <div class="nav-bar">
        <a href="dashboard.html">Dashboard</a>
        <a href="user_management.php">User Management</a>
        <a href="contact_management.php" class="active">Contact Messages</a>
    </div>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success"><?= e((string) $success) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors["general"])): ?>
        <div class="alert alert-error"><?= e((string) $errors["general"]) ?></div>
    <?php endif; ?>

    <h2>Customer Messages</h2>

    <div class="search-box">
        <input type="text" id="contactSearch" placeholder="Live search by name, email, subject, message, or status...">
        <span class="search-status" id="contactSearchStatus"><?= count($contacts) ?> message(s)</span>
    </div>

    <div class="table-wrap">
        <table border="2" class="data-table" id="msgtable" data-csrf="<?= e($csrfToken) ?>">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="contactTableBody">
                <?php if (empty($contacts)): ?>
                    <tr>
                        <td colspan="7" class="empty-row">No customer messages found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($contacts as $row): ?>
                        <?php $rowStatus = (string) $row["status"]; ?>
                        <tr>
                            <td><?= e((string) $row["id"]) ?></td>
                            <td><?= e((string) $row["customer_name"]) ?></td>
                            <td><?= e((string) $row["customer_email"]) ?></td>
                            <td><?= e((string) $row["subject"]) ?></td>
                            <td><?= e((string) $row["message"]) ?></td>
                            <td>
                                <span class="badge badge-<?= $rowStatus === "read" ? "read" : "new" ?>">
                                    <?= e($rowStatus) ?>
                                </span>
                            </td>
                            <td class="action-cell">
                                <button
                                    type="button"
                                    onclick="selectContact(this)"
                                    data-id="<?= e((string) $row["id"]) ?>"
                                    data-status="<?= e($rowStatus) ?>"
                                    data-name="<?= e((string) $row["customer_name"]) ?>"
                                    data-subject="<?= e((string) $row["subject"]) ?>"
                                >Select</button>
                                <form action="../Controller/contact_controller.php" method="post" class="inline-form" onsubmit="return confirmDeleteContact();">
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

    <form id="contactForm" action="../Controller/contact_controller.php" method="post" novalidate onsubmit="return validateContactForm()">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" name="action" value="update_status">

        <fieldset>
            <legend>Update Message Status</legend>
            <table>
                <tr>
                    <td style="width: 190px;"><label for="msgid">Message ID:</label></td>
                    <td>
                        <input type="text" id="msgid" name="id" value="<?= $oldId > 0 ? e((string) $oldId) : "" ?>" placeholder="Click 'Select' on a row or enter numeric ID">
                        <span class="form-hint" id="selectedContactInfo">Select a message from the table above to update its status.</span>
                        <span class="field-error" id="errMsgId"><?= e((string) ($errors["id"] ?? "")) ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="statusselect">Update Status:</label></td>
                    <td>
                        <select id="statusselect" name="status">
                            <option value="new" <?= $oldStatus === "new" ? "selected" : "" ?>>New</option>
                            <option value="read" <?= $oldStatus === "read" ? "selected" : "" ?>>Read</option>
                        </select>
                        <span class="field-error" id="errMsgStatus"><?= e((string) ($errors["status"] ?? "")) ?></span>
                    </td>
                </tr>

                <tr>
                    <td></td>
                    <td>
                        <button type="submit">Save Status</button>
                        <button type="button" class="btn-secondary" onclick="resetContactForm()">Clear</button>
                    </td>
                </tr>
            </table>

            <p id="statusMessage"></p>
        </fieldset>
    </form>

    <script src="../assets/user_contact.js"></script>
</body>
</html>