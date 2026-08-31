<?php
session_start();
include 'db.php';

// -----------------------------
// LOGIN PROCESSING
// -----------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch driver by email
    $stmt = $conn->prepare("SELECT * FROM drivers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $driver = $result->fetch_assoc();

        if(password_verify($password, $driver['password'])){

            $_SESSION['driver_id'] = $driver['id'];
            $_SESSION['driver_name'] = $driver['name'];

            echo "<script>alert('Login successful!'); window.location='driverdash.php';</script>";
            exit();

        } else {
            $error = "❌ Incorrect password!";
        }
    } else {
        $error = "❌ Driver not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Driver Login | Fuel On</title>
  <link rel="stylesheet" href="auth.css?v=2" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    /* Inline style for error message to match new theme */
    .error-msg {
        color: #d93025;
        background-color: #fce8e6;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-size: 14px;
        border: 1px solid #d93025;
    }
  </style>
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
        <i class="fa-solid fa-truck-fast"></i>
        <h1>Driver Portal</h1>
        <p>Deliver fuel, track orders, and manage your deliveries with ease.</p>
      </div>
    </div>

    <!-- Right Side: Form -->
    <div class="auth-form-container">
      <a href="index.html" class="stylish-home-btn" title="Back to Home">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
      </a>
      
      <h2>Driver Login</h2>
      <p class="sub-text">Welcome back, partner! Please login to continue.</p>

      <?php if(isset($error)): ?>
          <div class="error-msg"><?= $error ?></div>
      <?php endif; ?>

      <form action="" method="POST">
        <div class="input-group">
          <label for="email">Driver Email</label>
          <input type="email" id="email" name="email" required placeholder="driver@fuelon.com" />
        </div>
        
        <div class="input-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required placeholder="Enter your password" />
        </div>
        
        <button type="submit" class="btn">Login</button>
      </form>
      
      <!-- Drivers usually registered by admin, but keeping structure clean -->
    </div>
  </div>

</body>
</html>
