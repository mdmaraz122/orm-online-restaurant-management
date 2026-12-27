<?php

require_once __DIR__ . "/../auth.php";

$errors = $_SESSION["login_errors"] ?? [];
$oldEmail = $oldEmail = $_SESSION["login_email"] 
            ?? $_COOKIE["remember_admin"] 
            ?? "";
unset($_SESSION["login_errors"]);
unset($_SESSION["login_email"]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link rel="stylesheet" href="../assets/login.css">
</head>

<body>
  <div class="auth-container">
    <h1 class="page-title">Admin Portal</h1>

    <div class="card-box">
      <div class="form-section">

        <h2>Admin Sign In</h2>

        <div id="error-message" class="error-show"
          style="display: <?php echo empty($errors["general"]) ? "none" : "block"; ?>;">
          <?php echo e($errors["general"] ?? ""); ?>
        </div>

        <form method="POST"
              action="../Controller/loginValidation.php"
              onsubmit="return validateLogin()"
              novalidate>

          <div class="input-grp">

            <label for="email">Email</label>

            <input type="email" id="email" name="email"
                   value="<?php echo e($oldEmail); ?>">

            <div class="error-text" id="email-error">
              <?php echo e($errors["email"] ?? ""); ?>
            </div>

          </div>

          <div class="input-grp">

            <label for="password">Password</label>

            <input type="password" id="password" name="password">

            <div class="error-text" id="password-error">
              <?php echo e($errors["password"] ?? ""); ?>
            </div>

          </div>
<div class="remember-me">
  <input type="checkbox" name="remember" id="remember"
    <?php if (isset($_COOKIE["remember_admin"])) echo "checked"; ?>>

  <label for="remember">Remember Me</label>
</div>
          <button type="submit" class="login-btn">
            Access Dashboard
          </button>

          <p class="switch-text">
            New staff or manager? <a href="admin-register.php">Register here</a>
          </p>

        </form>

      </div>
    </div>
  </div>

  <script src="../assets/login.js"></script>

</body>
</html>