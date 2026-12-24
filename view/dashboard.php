<?php

require_once __DIR__ . "/../auth.php";

requireLogin();

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Admin dashboard for the Online Restaurant">

  <title>Admin Dashboard</title>

  <link rel="stylesheet" href="../assets/dashboard.css?v=3">

</head>

<body>

  <header class="topbar">

    <h1>Restaurant Admin</h1>

    <div class="top-actions">

      <button type="button" id="toggle-btn">Hide Menu</button>

      <form method="POST" action="../Controller/logout.php"
            onsubmit="return confirm('Are you sure you want to logout?');">

        <button type="submit" id="logout-btn">Logout</button>

      </form>

    </div>

  </header>

  <div class="layout">

    <nav class="sidebar" id="sidebar">

      <ul>

        <li>
          <a href="dashboard.php" class="active">Dashboard</a>
        </li>

        <?php if ($_SESSION["admin_role"] == "Manager") { ?>

          <li>
            <a href="admin-register.php">Register Staff</a>
          </li>

        <?php } ?>

      </ul>

    </nav>

    <main class="content">

      <h2 id="greeting"></h2>

      <p>
        Welcome, <?php echo e($_SESSION["admin_name"]); ?>
      </p>

      <p>
        Role: <?php echo e($_SESSION["admin_role"]); ?>
      </p>

      <p id="today"></p>

      <section class="cards" id="cards"></section>

      <section>

        <h3>Registered Staff</h3>

        <div class="search-box">

          <label for="search">Search Staff</label>

          <input type="text"
                 id="search"
                 placeholder="Search by ID, name, email or role"
                 autocomplete="off"
                 oninput="loadDashboard()">

        </div>

        <p id="search-message"></p>

        <table id="staff-table"
               data-role="<?php echo e($_SESSION["admin_role"]); ?>"
               data-current-id="<?php echo e($_SESSION["admin_id"]); ?>">

          <thead>

            <tr>

              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Role</th>

              <?php if ($_SESSION["admin_role"] == "Manager") { ?>

                <th>Actions</th>

              <?php } ?>

            </tr>

          </thead>

          <tbody id="staff-body"></tbody>

        </table>

      </section>

    </main>

  </div>

  <script src="../assets/dashboard.js?v=6"></script>

</body>

</html>