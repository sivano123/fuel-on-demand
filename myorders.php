<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
$user_id = $_SESSION['user_id'];

$query = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Fuel On</title>
    <link rel="stylesheet" href="dashboard.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
                <a href="myorders.php" class="active">History</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <div style="text-align:center; margin-bottom:40px;">
            <h2 style="font-size:32px; font-weight:700;">Order History</h2>
            <p style="color:rgba(255,255,255,0.6)">View and track your past fuel requests.</p>
        </div>

        <?php if($result->num_rows == 0): ?>
            <div class="card" style="text-align:center; padding:50px;">
                <i class="fa-solid fa-folder-open" style="font-size:40px; color:rgba(255,255,255,0.2); margin-bottom:20px;"></i>
                <h3 style="color:rgba(255,255,255,0.5)">No orders found.</h3>
                <a href="order.html" class="card-btn" style="margin-top:20px;">Place First Order</a>
            </div>
        <?php else: ?>
            
            <div class="cards-grid">
                <?php while($row = $result->fetch_assoc()): 
                    $statusClass = 'status-pending';
                    if($row['status'] == 'Accepted') $statusClass = 'status-accepted';
                    if($row['status'] == 'On the Way') $statusClass = 'status-onway';
                    if($row['status'] == 'Delivered') $statusClass = 'status-delivered';
                    if($row['status'] == 'Cancelled') $statusClass = 'status-cancelled';
                ?>
                
                <div class="card" data-tilt>
                    <div class="card-content">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:15px;">
                            <div style="font-weight:700; color:var(--primary-green); font-size:18px;">
                                #<?php echo $row['id']; ?>
                            </div>
                            <span class="status-badge <?php echo $statusClass; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </div>

                        <div style="margin-bottom:20px;">
                            <div style="font-size:14px; color:rgba(255,255,255,0.7); margin-bottom:5px;">
                                <i class="fa-solid fa-gas-pump" style="width:20px; text-align:center;"></i> 
                                <?php echo ucfirst($row['fuel_type']); ?> (<?php echo $row['quantity']; ?> L)
                            </div>
                            <div style="font-size:14px; color:rgba(255,255,255,0.7); margin-bottom:5px;">
                                <i class="fa-solid fa-calendar" style="width:20px; text-align:center;"></i>
                                <?php echo date('M d, Y', strtotime($row['delivery_date'])); ?>
                            </div>
                            <div style="font-size:14px; color:rgba(255,255,255,0.7);">
                                <i class="fa-solid fa-credit-card" style="width:20px; text-align:center;"></i>
                                ₹<?php echo $row['total_price']; ?>
                            </div>
                        </div>

                        <div style="border-top:1px solid rgba(255,255,255,0.1); padding-top:15px; display:flex; justify-content:space-between; align-items:center;">
                            <span style="font-size:12px; color:rgba(255,255,255,0.3)">
                                <?php echo $row['payment_method']; ?>
                            </span>
                            <?php if($row['status'] != 'Cancelled' && $row['status'] != 'Delivered'): ?>
                                <a href="trackorder.php" class="card-btn" style="padding: 6px 15px; font-size:12px;">Track</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php endwhile; ?>
            </div>

        <?php endif; ?>
        
        <footer style="margin-top:50px;">&copy; 2025 Fuel On.</footer>
    </div>

    <!-- Scripts for 3D Tilt & Spotlight -->
    <script>
        // Mouse Spotlight & Parallax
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

        // 3D Tilt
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
