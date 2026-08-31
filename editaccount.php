<?php
session_start();
include 'db.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $update = mysqli_query($conn, "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id='$user_id'");

    if($update){
        $success = "Profile updated successfully!";
        // Refresh user data
        $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
        $user = mysqli_fetch_assoc($result);
    } else {
        $error = "Failed to update profile.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Account | Fuel On</title>
    <link rel="stylesheet" href="dashboard.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: var(--primary-green);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
            margin-top: 20px;
        }
        .submit-btn:hover {
            background: var(--dark-green);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(76, 175, 80, 0.5);
        }
        .message-box {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 500;
        }
        .msg-success { background: rgba(76, 175, 80, 0.1); color: #4caf50; border: 1px solid #4caf50; }
        .msg-error { background: rgba(244, 67, 54, 0.1); color: #ef5350; border: 1px solid #ef5350; }
    </style>
</head>
<body>

    <!-- Parallax Orbs -->
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>
    <div class="bg-orb orb-3"></div>

    <div class="dashboard-wrapper">
        <header>
            <div class="logo">
                <i class="fa-solid fa-gas-pump"></i> Fuel On
            </div>
            <nav>
                <a href="userhome.php">Dashboard</a>
                <a href="order.html">Order Fuel</a>
                <a href="myorders.php">History</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <div class="form-card card" style="opacity:1; animation: fadeInUp 0.8s ease-out; max-width: 900px;">
            <div style="text-align: center; margin-bottom: 40px;">
                <div style="width: 100px; height: 100px; background: rgba(255,255,255,0.05); border-radius: 50%; margin: 0 auto 25px; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 30px rgba(76, 175, 80, 0.2);">
                    <i class="fa-solid fa-user-pen" style="font-size: 40px; color: var(--primary-green);"></i>
                </div>
                <h2 style="font-size: 32px; margin-bottom: 10px;">Edit Profile</h2>
                <p style="color:rgba(255,255,255,0.6); font-size: 16px;">Update your personal details and account settings.</p>
            </div>

            <?php if(isset($success)) echo "<div class='message-box msg-success'><i class='fa-solid fa-check-circle'></i> $success</div>"; ?>
            <?php if(isset($error)) echo "<div class='message-box msg-error'><i class='fa-solid fa-circle-exclamation'></i> $error</div>"; ?>

            <form method="POST">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div class="form-group">
                        <label><i class="fa-solid fa-user" style="color:var(--primary-green); margin-right:8px;"></i> Full Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="glass-input" required style="font-size: 16px;">
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-envelope" style="color:var(--primary-green); margin-right:8px;"></i> Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="glass-input" required style="font-size: 16px;">
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-phone" style="color:var(--primary-green); margin-right:8px;"></i> Phone Number</label>
                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" class="glass-input" pattern="[0-9]{10}" title="Ten digits code" required style="font-size: 16px;">
                </div>

                <button type="submit" class="submit-btn">Save Changes</button>
            </form>
            
            <div style="text-align:center; margin-top:20px;">
                <a href="userhome.php" class="card-btn" style="padding: 10px 25px;">
                    <i class="fa-solid fa-house"></i> Home
                </a>
            </div>
        </div>

        <footer style="margin-top:50px;">&copy; 2025 Fuel On. Premium Profile Management.</footer>
    </div>

    <!-- Mouse Spotlight Script -->
    <script>
        document.addEventListener('mousemove', (e) => {
            const x = e.clientX;
            const y = e.clientY;
            document.documentElement.style.setProperty('--mouse-x', x + 'px');
            document.documentElement.style.setProperty('--mouse-y', y + 'px');
            document.querySelectorAll('.bg-orb').forEach((orb, index) => {
                const speed = (index + 1) * 20;
                const xPos = (window.innerWidth - x * speed) / 100;
                const yPos = (window.innerHeight - y * speed) / 100;
                orb.style.transform = `translate(${xPos}px, ${yPos}px)`;
            });
        });
    </script>
</body>
</html>
