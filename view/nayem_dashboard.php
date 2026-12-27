<?php
require_once __DIR__ . "/../auth.php";

header("Cache-Control: no-store");
require_once __DIR__ . "/../Model/nayem_customer.php";
$search = $_GET["search"] ?? "";
if (is_string($search)) {
    $search = trim($search);
} else {
    $search = "";
}
$result = getCustomers($search);
$message = $_SESSION["DashboardMessage"] ?? "";
unset($_SESSION["DashboardMessage"]);
require __DIR__ . "/nayem_header.php";
?>
<h2>User Manage</h2>
<p><?php echo htmlspecialchars($message); ?></p>
    <h3>Registered Customers</h3>
    <form action="nayem_dashboard.php" method="get">
        <label>Search by customer name or customer ID
            <input type="text" id="LiveSearch" name="search" maxlength="100"
                value="<?php echo htmlspecialchars($search); ?>">
        </label>
        <button type="submit">Search</button>
        <a href="nayem_dashboard.php">Show all</a>
    </form>
    <div id="liveResults" aria-live="polite"></div>
    <table>
        <tr><th>ID</th><th>Customer Name</th><th>Customer ID</th><th>Username</th>
            <th>Email</th><th>Actions</th></tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row["id"]); ?></td>
                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                <td><?php echo htmlspecialchars($row["id_number"]); ?></td>
                <td><?php echo htmlspecialchars($row["username"]); ?></td>
                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                <td>
                    <a href="nayem_update.php?id=<?php echo htmlspecialchars($row["id"]); ?>">Edit</a>
                    <form class="inline" action="../Controller/nayem_delete.php"
                        method="post" onsubmit="return confirm('Delete this demo customer?')">
                        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row["id"]); ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
<p><a href="nayem_contact.php">Back to Contact</a></p>
<?php require __DIR__ . "/nayem_footer.php"; ?>
