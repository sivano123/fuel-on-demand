<?php
session_start();

// FIXED ADMIN LOGIN (no database needed)
$ADMIN_EMAIL = "admin@fuelon.com";
$ADMIN_PASS = "admin123";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($email === $ADMIN_EMAIL && $password === $ADMIN_PASS){
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_email'] = $ADMIN_EMAIL;
        
        // Premium Success Alert
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
            <style>body{font-family:"Poppins",sans-serif;background:#2c3e50;}</style>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: "success",
                title: "Admin Access Granted",
                text: "Welcome back, Admin. Loading dashboard...",
                timer: 2000,
                showConfirmButton: false,
                background: "#ffffff",
                iconColor: "#2c7a36",
                backdrop: "rgba(0,0,0,0.8)",
                showClass: { popup: "animate__animated animate__fadeInDown" },
                hideClass: { popup: "animate__animated animate__fadeOutUp" }
            }).then(() => { window.location="admindashboard.php"; });
        </script>
        </body></html>';
        exit();
        
    } else {
        // Premium Error Alert
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <style>body{font-family:"Poppins",sans-serif;background:#2c3e50;}</style>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: "error",
                title: "Access Denied",
                text: "Invalid Admin Credentials",
                confirmButtonColor: "#d33",
                confirmButtonText: "Try Again",
                backdrop: "rgba(100,0,0,0.4)"
            }).then(() => { window.history.back(); });
        </script>
        </body></html>';
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | Fuel On</title>
  <link rel="stylesheet" href="auth.css?v=2" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
  <ul class="bubbles">
    <li></li><li></li><li></li><li></li><li></li>
    <li></li><li></li><li></li><li></li><li></li>
  </ul>
  <div class="auth-wrapper">
    <!-- Left Side: Visual -->
    <div class="auth-visual">
      <div class="auth-visual-content">
        <i class="fa-solid fa-user-shield"></i>
        <h1>Admin Portal</h1>
        <p>Manage users, drivers, and orders efficiently from one central dashboard.</p>
      </div>
    </div>

    <!-- Right Side: Form -->
    <div class="auth-form-container">
      <a href="index.html" class="stylish-home-btn" title="Back to Home">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
      </a>
      
      <h2>Admin Access</h2>
      <p class="sub-text">Please login to access the admin dashboard.</p>

      <form action="" method="POST">
        <div class="input-group">
          <label for="email">Admin Email</label>
          <input type="email" id="email" name="email" required placeholder="admin@fuelon.com" />
        </div>
        
        <div class="input-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required placeholder="Enter admin password" />
        </div>
        
        <button type="submit" class="btn">Login</button>
      </form>
      
      <!-- Removed Create Account link as admins are likely pre-provisioned or hardcoded -->
    </div>
  </div>

</body>
</html>
