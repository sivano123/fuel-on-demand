

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Fuel On</title>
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
        <i class="fa-solid fa-gas-pump"></i>
        <h1>Fuel On</h1>
        <p>Premium fuel delivery service at your doorstep. Fast, safe, and reliable.</p>
      </div>
    </div>

    <!-- Right Side: Form -->
    <div class="auth-form-container">
      <a href="index.html" class="stylish-home-btn" title="Back to Home">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
      </a>
      
      <h2>Welcome Back!</h2>
      <p class="sub-text">Please login to continue to your dashboard.</p>

      <form action="loginaction.php" method="POST">
        <div class="input-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" required placeholder="name@example.com" />
        </div>
        
        <div class="input-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required placeholder="Enter your password" />
        </div>
        
        <button type="submit" class="btn">Login</button>
      </form>

      <div class="auth-link">
        <p>Don’t have an account? <a href="register.php">Create Account</a></p>
      </div>
    </div>
  </div>

</body>
</html>
