<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Signup - ValSyntrix</title>
  <link rel="stylesheet" href="signup.css" />
</head>

<body>

  <div class="reset-container">
    <div class="header">
      <img src="assets/VAL_LOGO.png" width="70" height="70" alt="Valenzuela Logo" />

      <div class="header-text">
        <span class="small-text">CITY GOVERNMENT OF VALENZUELA</span>
        <span class="title">ValSyntrix</span>
        <span class="subtitle">HELP US TO SERVE YOU BETTER!</span>
      </div>
    </div>

    <h2>CREATE ADMIN ACCOUNT</h2>

    <form method="POST" action="admin_register.php">
      <div class="form-row">
        <label for="fullname"><span class="red-text">Full Name:</span></label>
        <input type="text" id="fullname" name="admin_fullName" placeholder="Enter your full name" required
          autocomplete="name" />
      </div>

      <div class="form-row">
        <label for="email"><span class="red-text">Email:</span></label>
        <input type="email" id="email" name="admin_email" placeholder="Enter your email address" required
          autocomplete="email" />
      </div>

      <div class="form-row">
        <label for="password"><span class="red-text">Password:</span></label>
        <input type="password" id="password" name="admin_password" placeholder="Enter your password" required
          autocomplete="off" />
      </div>

      <div class="age-role-row">
        <label for="age"><span class="red-text">Age:</span></label>
        <input type="number" id="age" name="admin_age" placeholder="" min="1" max="120" required />

        <label for="role"><span class="red-text">Role:</span></label>
        <select id="role" name="admin_role" required>
          <option value="" disabled selected>Select your role</option>
          <option value="user">User</option>
          <option value="admin">Admin</option>
          <option value="guest">Guest</option>
        </select>
      </div>

      <button type="submit" name="create_account" class="btn">SIGN UP</button>
    </form>
    <p>Already have an account? <a href="admin_login.html">Login</a></p>
  </div>

</body>

</html>