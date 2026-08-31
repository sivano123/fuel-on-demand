<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// CANCEL LOGIC
if (isset($_GET['cancel'])) {
    $cancel_id = intval($_GET['cancel']);
    $check = $conn->prepare("SELECT status FROM orders WHERE id=? AND user_id=?");
    $check->bind_param("ii", $cancel_id, $user_id);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();

    if ($res && trim($res['status']) == "Pending") {
        $update = $conn->prepare("UPDATE orders SET status='Cancelled' WHERE id=?");
        $update->bind_param("i", $cancel_id);
        $update->execute();
        echo "<script>alert('Order Cancelled Successfully'); window.location.href='trackorder.php';</script>";
    } else {
        echo "<script>alert('Cannot cancel this order.'); window.location.href='trackorder.php';</script>";
    }
}

// FETCH ORDERS
$sql = "SELECT o.*, d.name AS driver_name, d.phone AS driver_phone, da.driver_id 
        FROM orders o 
        LEFT JOIN driver_assignments da ON o.id = da.order_id AND da.status = 'Assigned'
        LEFT JOIN drivers d ON da.driver_id = d.id
        WHERE o.user_id = ?
        ORDER BY o.id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order | Fuel On</title>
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
                <a href="myorders.php">History</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <div style="text-align:center; margin-bottom:40px;">
            <h2 style="font-size:32px; font-weight:700;">Live Tracking</h2>
            <p style="color:rgba(255,255,255,0.6)">Real-time status updates for your deliveries.</p>
        </div>

        <?php if ($orders->num_rows == 0): ?>
            <div class="card" style="text-align:center; padding:50px;">
                <h3 style="color:rgba(255,255,255,0.5)">No active orders to track.</h3>
            </div>
        <?php endif; ?>

        <?php while($order = $orders->fetch_assoc()): 
            $status = trim($order['status']);
            
            // Logic for Timeline Steps
            // Steps: placed -> assigned -> onway -> delivered
            $s1=$s2=$s3=$s4=""; // Classes: '' or 'active' or 'completed'
            
            // 1. Placed
            if($status == 'Pending') { $s1 = 'active'; }
            else { $s1 = 'completed'; } // If passed pending, it's completed

            // 2. Assigned
            if($status == 'Driver Assigned') { $s2 = 'active'; }
            if($status == 'On the Way' || $status == 'Delivered') { $s2 = 'completed'; }

            // 3. On Way
            if($status == 'On the Way') { $s3 = 'active'; }
            if($status == 'Delivered') { $s3 = 'completed'; }

            // 4. Delivered
            if($status == 'Delivered') { $s4 = 'completed'; } // Final state
            
            // Cancelled Override
            if($status == 'Cancelled') { $s1=$s2=$s3=$s4=""; } 
        ?>

        <div class="card" style="margin-bottom: 40px; overflow:visible;">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:15px; margin-bottom:20px;">
                <div>
                    <h3 style="margin:0;">Order #<?php echo $order['id']; ?></h3>
                    <div style="font-size:13px; color:rgba(255,255,255,0.5); margin-top:5px;">
                        <?php echo $order['fuel_type']; ?> • <?php echo $order['quantity']; ?> Litres
                    </div>
                </div>
                <div style="text-align:right;">
                    <?php if($status == 'Pending'): ?>
                        <a href="trackorder.php?cancel=<?php echo $order['id']; ?>" class="card-btn" style="border-color:#ef5350; color:#ef5350;">Cancel Order</a>
                    <?php elseif($status == 'Cancelled'): ?>
                        <span class="status-badge status-cancelled">Cancelled</span>
                    <?php else: ?>
                        <span class="status-badge status-onway"><?php echo $status; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- NEON TIMELINE -->
            <?php if($status != 'Cancelled'): ?>
            <div class="timeline-track">
                
                <div class="timeline-step <?php echo $s1; ?>">
                    <div class="timeline-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                    <div class="timeline-label">Placed</div>
                </div>
                
                <div class="timeline-step <?php echo $s2; ?>">
                    <div class="timeline-icon"><i class="fa-solid fa-user-check"></i></div>
                    <div class="timeline-label">Assigned</div>
                </div>
                
                <div class="timeline-step <?php echo $s3; ?>">
                    <div class="timeline-icon"><i class="fa-solid fa-truck-fast"></i></div>
                    <div class="timeline-label">On Way</div>
                </div>
                
                <div class="timeline-step <?php echo $s4; ?>">
                    <div class="timeline-icon"><i class="fa-solid fa-flag-checkered"></i></div>
                    <div class="timeline-label">Delivered</div>
                </div>

            </div>
            <?php else: ?>
                <div style="text-align:center; padding: 20px; color: rgba(255,255,255,0.3);">
                    Order tracking unavailable (Cancelled).
                </div>
            <?php endif; ?>

            <!-- Driver Info Section -->
            <?php if($order['driver_id']): ?>
                <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 12px; display:flex; justify-content:space-between; align-items:center;">
                    <div style="display:flex; align-items:center; gap:15px;">
                        <div style="width:40px; height:40px; background:var(--primary-green); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff;">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div>
                            <div style="font-weight:600; font-size:14px;"><?php echo $order['driver_name']; ?></div>
                            <div style="font-size:12px; color:rgba(255,255,255,0.5);">Pilot</div>
                        </div>
                    </div>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $order['latitude']; ?>,<?php echo $order['longitude']; ?>" target="_blank" class="card-btn" style="font-size:12px;">
                        <i class="fa-solid fa-map-location-dot"></i> Track Live
                    </a>
                </div>
                <div style="margin-top:10px; font-size:12px; color:rgba(255,255,255,0.4);">
                    <i class="fa-solid fa-phone"></i> <?php echo $order['driver_phone']; ?>
                </div>
            <?php endif; ?>

        </div>

        <?php endwhile; ?>

        <footer style="margin-top:50px;">&copy; 2025 Fuel On.</footer>
    </div>

    <!-- Interactive Scripts (Shared) -->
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
