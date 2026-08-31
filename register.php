<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | Fuel On</title>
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
        <i class="fa-solid fa-user-plus"></i>
        <h1>Join Fuel On</h1>
        <p>Create your account today and enjoy hassle-free fuel delivery.</p>
      </div>
    </div>

    <!-- Right Side: Form -->
    <div class="auth-form-container">
      <a href="index.html" class="stylish-home-btn" title="Back to Home">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
      </a>
      
      <h2>Create Account</h2>
      <p class="sub-text">Fill in the details below to get started.</p>

      <form action="registeraction.php" method="POST">
        <div class="input-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" required placeholder="John Doe" />
        </div>

        <div class="input-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" required placeholder="name@example.com" />
        </div>

        <div class="input-group">
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" name="phone" required placeholder="10-digit mobile number" maxlength="10" />
        </div>

        <div class="input-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required placeholder="Create a strong password" />
        </div>

        <button type="submit" class="btn">Register</button>
      </form>

      <div class="auth-link">
        <p>Already have an account? <a href="login.php">Login Here</a></p>
      </div>
    </div>
  </div>

  <script>
    // Phone number MUST be digits only
    const phoneInput = document.getElementById("phone");
    if(phoneInput){
      phoneInput.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "");
      });
    }
  </script>

</body>
</html>
