<?php
session_start();
date_default_timezone_set('Asia/Kolkata'); // ⭐ Fix: Set Correct Timezone
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
$user_id = $_SESSION['user_id'];

// Fetch user info
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

// Fetch orders
$orders_query = mysqli_query($conn, "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC LIMIT 5");

// Determine Time of Day
$hour = date('H');
if ($hour >= 5 && $hour < 12) { $greeting = "Good Morning"; }
elseif ($hour >= 12 && $hour < 16) { $greeting = "Good Afternoon"; }
else { $greeting = "Good Evening"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Fuel On</title>
    <link rel="stylesheet" href="dashboard.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <!-- Parallax Orbs -->
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>
    <div class="bg-orb orb-3"></div>

    <div class="dashboard-wrapper">
        
        <!-- Glass Header -->
        <header>
            <div class="logo">
                <i class="fa-solid fa-gas-pump"></i> Fuel On
            </div>
            <nav>
                <a href="userhome.php" class="active">Dashboard</a>
                <a href="order.html">Order Fuel</a>
                <a href="myorders.php">History</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <!-- 1. Fuel Price Ticker (Updated to Kerala Rates) -->
        <div class="ticker-wrap">
            <div class="ticker">
                <span class="ticker-item"><i class="fa-solid fa-location-dot"></i> Kerala Today: </span>
                <span class="ticker-item"><i class="fa-solid fa-gas-pump"></i> Petrol: ₹107.48</span>
                <span class="ticker-item"><i class="fa-solid fa-truck-droplet"></i> Diesel: ₹96.48</span>
                <span class="ticker-item"><i class="fa-solid fa-bolt"></i> Power Petrol: ₹112.50</span>
                <span class="ticker-item"><i class="fa-solid fa-leaf"></i> CNG: ₹86.00</span>
                <!-- Duplicate -->
                <span class="ticker-item"><i class="fa-solid fa-location-dot"></i> Kerala Today: </span>
                <span class="ticker-item"><i class="fa-solid fa-gas-pump"></i> Petrol: ₹107.48</span>
                <span class="ticker-item"><i class="fa-solid fa-truck-droplet"></i> Diesel: ₹96.48</span>
                <span class="ticker-item"><i class="fa-solid fa-bolt"></i> Power Petrol: ₹108.90</span>
            </div>
        </div>

        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="greeting" id="dynamicGreeting"><?php echo $greeting; ?></div>
            <div class="welcome-title">
                <span id="typewriterText"></span><span class="cursor">|</span>
            </div>
        </div>

        <!-- 3D Tilt Cards -->
        <div class="cards-grid">
            
            <!-- Card 1 -->
            <div class="card" data-tilt>
                <div class="card-content">
                    <i class="fa-solid fa-user-circle card-icon"></i>
                    <h3>My Profile</h3>
                    <p>Update personal details, change password, or manage preferences.</p>
                    <a href="editaccount.php" class="card-btn">Edit Profile</a>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="card" data-tilt>
                <div class="card-content">
                    <i class="fa-solid fa-fire-burner card-icon"></i>
                    <h3>Order Fuel</h3>
                    <p>Running low? Request a delivery to your location instantly.</p>
                    <a href="order.html" class="card-btn">Place Order</a>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="card" data-tilt>
                <div class="card-content">
                    <i class="fa-solid fa-map-location-dot card-icon"></i>
                    <h3>Track Order</h3>
                    <p>Live tracking of your fuel delivery pilot in real-time.</p>
                    <a href="trackorder.php" class="card-btn">Track Live</a>
                </div>
            </div>



        </div>

        <!-- Recent Orders Table -->
        <div class="table-section">
            <div class="table-header">
                <h3>Recent Activity</h3>
                <a href="myorders.php" class="card-btn" style="font-size:12px; padding: 8px 16px;">View All</a>
            </div>
            
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fuel</th>
                        <th>Qty</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($orders_query) > 0){
                        while($order = mysqli_fetch_assoc($orders_query)){
                            $status_class = 'status-pending';
                            $icon = 'fa-clock';
                            
                            if($order['status']=='On the Way') { $status_class='status-onway'; $icon = 'fa-truck-fast'; }
                            if($order['status']=='Delivered') { $status_class='status-delivered'; $icon = 'fa-check'; }
                            
                            echo "<tr>
                                    <td>#{$order['id']}</td>
                                    <td>{$order['fuel_type']}</td>
                                    <td>{$order['quantity']} L</td>
                                    <td><span class='status-badge $status_class'>{$order['status']}</span></td>
                                    <td>".date('M d, Y', strtotime($order['created_at']))."</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 30px; color: rgba(255,255,255,0.4);'>No recent orders found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <footer>
            &copy; 2025 Fuel On. Premium Fuel Delivery.
        </footer>

    </div>

    <script>
        // 1. Dynamic Greeting (Already set by PHP/JS)
        
        // 2. Typewriter Effect
        const textToType = "Welcome back, <?php echo explode(' ', $user['name'])[0]; ?>.";
        const typeWriterElement = document.getElementById('typewriterText');
        let i = 0;
        
        function typeWriter() {
            if (i < textToType.length) {
                typeWriterElement.innerHTML += textToType.charAt(i);
                i++;
                setTimeout(typeWriter, 100); // Speed of typing
            }
        }
        
        // Start typing on load
        window.onload = typeWriter;

        // 3. Mouse Spotlight & Parallax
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

        // 4. Vanilla 3D Tilt Logic
        const cards = document.querySelectorAll('.card[data-tilt]');
        
        cards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / centerY) * -10;
                const rotateY = ((x - centerX) / centerX) * 10;

                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = `perspective(1000px) rotateX(0) rotateY(0) scale(1)`;
            });
        });

    </script>
</body>
</html>
