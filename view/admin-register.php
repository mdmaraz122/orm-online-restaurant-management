<?php

require_once __DIR__ . "/../auth.php";

requireAdmin();

$errors = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];
$success = $_SESSION["success"] ?? "";

unset($_SESSION["errors"]);
unset($_SESSION["old"]);
unset($_SESSION["success"]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Registration</title>
  <link rel="stylesheet" href="../assets/login.css">
  <link rel="stylesheet" href="../assets/register.css">
</head>

<body>
  <div class="auth-container">
    <h1 class="page-title">Admin Portal</h1>

    <div class="card-box">
      <div class="form-section">

        <h2>Create Admin Account</h2>

        <div id="error-message" class="error-show"
          style="display: <?php echo empty($errors["general"]) ? "none" : "block"; ?>;">
          <?php echo e($errors["general"] ?? ""); ?>
        </div>

        <div id="success-message" class="success-show"
          style="display: <?php echo empty($success) ? "none" : "block"; ?>;">
          <?php echo e($success); ?>
        </div>

        <form method="POST"
              action="../Controller/validate.php"
              
              novalidate>

          <div class="form-grid">

            <div class="input-grp">

              <label for="name">Full Name</label>

              <input type="text" id="name" name="name"
                     placeholder="Enter your full name"
                     value="<?php echo e($old["name"] ?? ""); ?>">

              <div class="error-text" id="name-error">
                <?php echo e($errors["name"] ?? ""); ?>
              </div>

            </div>

            <div class="input-grp">

              <label for="email">Email</label>

              <input type="email" id="email" name="email"
                     placeholder="Enter your email"
                     value="<?php echo e($old["email"] ?? ""); ?>"
  onblur="checkEmail()">
              <div class="error-text" id="email-error">
                <?php echo e($errors["email"] ?? ""); ?>
              </div>

            </div>

            <div class="input-grp">

              <label for="phone">Phone (11 digits)</label>

              <input type="text" id="phone" name="phone"
                     placeholder="01XXXXXXXXX"
                     value="<?php echo e($old["phone"] ?? ""); ?>">

              <div class="error-text" id="phone-error">
                <?php echo e($errors["phone"] ?? ""); ?>
              </div>

            </div>

            <div class="input-grp">

              <label for="role">Role</label>

              <select id="role" name="role">

                <option value="">-- Select role --</option>

                <option value="Manager"
                  <?php if (($old["role"] ?? "") == "Manager") echo "selected"; ?>>
                  Manager
                </option>

                <option value="Cashier"
                  <?php if (($old["role"] ?? "") == "Cashier") echo "selected"; ?>>
                  Cashier
                </option>

                <option value="Head Chef"
                  <?php if (($old["role"] ?? "") == "Head Chef") echo "selected"; ?>>
                  Head Chef
                </option>

              </select>

              <div class="error-text" id="role-error">
                <?php echo e($errors["role"] ?? ""); ?>
              </div>

            </div>

            <div class="choice-grp">

              <span class="choice-title">Gender</span>

              <div class="radio-row">

                <label for="male">

                  <input type="radio" id="male"
                         name="gender" value="Male"
                    <?php if (($old["gender"] ?? "") == "Male") echo "checked"; ?>>

                  Male

                </label>

                <label for="female">

                  <input type="radio" id="female"
                         name="gender" value="Female"
                    <?php if (($old["gender"] ?? "") == "Female") echo "checked"; ?>>

                  Female

                </label>

              </div>

              <div class="error-text" id="gender-error">
                <?php echo e($errors["gender"] ?? ""); ?>
              </div>

            </div>

            <div class="input-grp">

              <label for="password">Password</label>

              <input type="password" id="password" name="password"
                     placeholder="At least 8 characters">

              <div class="error-text" id="password-error">
                <?php echo e($errors["password"] ?? ""); ?>
              </div>

            </div>

            <div class="input-grp">

              <label for="confirm">Confirm Password</label>

              <input type="password" id="confirm" name="confirm"
                     placeholder="Repeat the password">

              <div class="error-text" id="confirm-error">
                <?php echo e($errors["confirm"] ?? ""); ?>
              </div>

            </div>

          </div>

          <div class="choice-grp">

            <label for="terms" class="terms-label">

              <input type="checkbox" id="terms"
                     name="terms" value="agree">

              I agree to the terms and conditions

            </label>

            <div class="error-text" id="terms-error">
              <?php echo e($errors["terms"] ?? ""); ?>
            </div>

          </div>

          <button type="submit" class="login-btn">
            Create Account
          </button>

          <p class="switch-text">
            Already registered? <a href="login.php">Login here</a>
          </p>

        </form>

      </div>
    </div>
  </div>

  <script src="../assets/register.js"></script>

</body>
</html>