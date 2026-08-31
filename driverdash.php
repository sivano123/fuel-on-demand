<?php
session_start();
include 'db.php';

if(!isset($_SESSION['driver_id'])){
    header("Location: driverlogin.php");
    exit();
}

$driver_id = $_SESSION['driver_id'];
$driver_name = $_SESSION['driver_name'];

$sql = "SELECT 
            o.*, 
            u.name AS customer_name,
            u.phone AS customer_phone
        FROM orders o
        JOIN driver_assignments da ON o.id = da.order_id
        LEFT JOIN users u ON o.user_id = u.id
        WHERE da.driver_id = ? AND da.status = 'Assigned'
        ORDER BY o.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard | Fuel On</title>
    <!-- Premium Dark Theme -->
    <link rel="stylesheet" href="dashboard.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .driver-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); /* Widened min-width */
            gap: 30px;
        }

        .order-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px; /* More padding */
            position: relative;
            overflow: hidden;
            transition: 0.3s;
            animation: fadeUp 0.6s ease forwards;
        }

        .order-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-green);
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
            background: rgba(255, 255, 255, 0.08);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .order-id {
            font-size: 24px; /* Big font */
            font-weight: 700;
            color: var(--primary-green);
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px; /* Readable badge */
            font-weight: 600;
            text-transform: uppercase;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
            color: rgba(255,255,255,0.95);
            font-size: 17px; /* Much larger body text */
        }

        .info-icon {
            width: 36px;
            height: 36px;
            font-size: 18px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-green);
            flex-shrink: 0;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 25px;
        }

        .btn-action {
            padding: 15px;
            border-radius: 14px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            font-size: 16px; /* Larger buttons */
        }

        .btn-map { background: rgba(33, 150, 243, 0.2); color: #64b5f6; border: 1px solid rgba(33, 150, 243, 0.3); }
        .btn-map:hover { background: rgba(33, 150, 243, 0.4); }

        .btn-call { background: rgba(76, 175, 80, 0.2); color: #81c784; border: 1px solid rgba(76, 175, 80, 0.3); }
        .btn-call:hover { background: rgba(76, 175, 80, 0.4); }

        .status-actions {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px dashed rgba(255,255,255,0.1);
            display: flex;
            gap: 15px;
        }

        .btn-status {
            flex: 1;
            padding: 14px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px; /* Larger status buttons */
            background: rgba(255,255,255,0.1);
            color: white;
            transition: 0.2s;
        }

        .btn-status.start:hover { background: #FF9800; color: black; }
        .btn-status.finish:hover { background: var(--primary-green); color: black; }

        /* MODAL STYLES (Dark Theme) */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(5px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1200;
            animation: fadeIn 0.3s ease;
        }

        .modal {
            background: #1e1e1e;
            border: 1px solid rgba(255,255,255,0.1);
            width: 320px;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            animation: zoomIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .modal h3 { color: white; margin: 0 0 10px 0; }
        .modal p.number { font-size: 24px; color: var(--primary-green); font-weight: 700; margin-bottom: 20px; }
        
        .modal-actions { display: flex; gap: 10px; justify-content: center; }
        
        .modal-btn {
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        
        .btn-copy { background: rgba(255,255,255,0.1); color: white; }
        .btn-dial { background: var(--primary-green); color: black; }
        
        .close-modal {
            background: transparent;
            border: none;
            color: rgba(255,255,255,0.4);
            margin-top: 15px;
            cursor: pointer;
            text-decoration: underline;
        }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes zoomIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }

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
                <i class="fa-solid fa-truck-fast"></i> Driver Panel
            </div>
            <div style="display:flex; align-items:center; gap:20px;">
                <span style="color:rgba(255,255,255,0.6); font-size:14px;">Hello, <b style="color:white;"><?= htmlspecialchars($driver_name) ?></b></span>
                <a href="driverlogout.php" class="btn-logout" style="color:#ff5252; font-size:14px;">
                    <i class="fa-solid fa-power-off"></i> Logout
                </a>
            </div>
        </header>

        <h2 style="color:white; margin-bottom:25px; font-weight:600;">Assigned Deliveries</h2>

        <?php if($result->num_rows == 0): ?>
            <div style="text-align:center; padding:50px; color:rgba(255,255,255,0.3);">
                <i class="fa-solid fa-box-open" style="font-size:40px; margin-bottom:15px;"></i>
                <p>No orders assigned yet.</p>
            </div>
        <?php else: ?>
            
            <div class="driver-grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="order-card">
                    
                    <div class="card-header">
                        <div class="order-id">#<?= $row['id'] ?></div>
                        <?php 
                            $statusClass = 'status-pending';
                            if(strpos($row['status'], 'Way') !== false) $statusClass = 'status-ontheway';
                            if(strpos($row['status'], 'Deliver') !== false) $statusClass = 'status-delivered';
                        ?>
                        <div class="status-badge" style="background:rgba(255,255,255,0.1); color:white;"><?= htmlspecialchars($row['status']) ?></div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon"><i class="fa-solid fa-user"></i></div>
                        <div>
                            <div style="font-weight:600; color:white;"><?= htmlspecialchars($row['customer_name']) ?></div>
                            <div style="font-size:14px; opacity:0.8;">Customer</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div>
                            <div style="color:white; line-height:1.4;"><?= htmlspecialchars($row['house_no']) ?>, <?= htmlspecialchars($row['street']) ?></div>
                            <div style="font-size:14px; opacity:0.8;"><?= htmlspecialchars($row['city']) ?> - <?= htmlspecialchars($row['pincode']) ?></div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon"><i class="fa-solid fa-gas-pump"></i></div>
                        <div>
                            <div style="color:white;"><?= htmlspecialchars($row['fuel_type']) ?> <b style="color:var(--primary-green); margin-left:5px;"><?= htmlspecialchars($row['quantity']) ?> L</b></div>
                            <div style="font-size:14px; opacity:0.8;">₹<?= htmlspecialchars($row['total_price']) ?> • <?= htmlspecialchars($row['payment_method']) ?></div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <a class="btn-action btn-map" href="https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($row['latitude']) ?>,<?= urlencode($row['longitude']) ?>" target="_blank">
                            <i class="fa-solid fa-diamond-turn-right"></i> Navigate
                        </a>
                        <button class="btn-action btn-call show-phone" data-phone="<?= htmlspecialchars($row['customer_phone']) ?>">
                            <i class="fa-solid fa-phone"></i> Call
                        </button>
                    </div>

                    <div class="status-actions">
                        <form method="POST" action="updatedriverstatus.php" style="flex:1;">
                            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="status" value="On The Way">
                            <button class="btn-status start">🚀 On My Way</button>
                        </form>

                        <form method="POST" action="updatedriverstatus.php" style="flex:1;">
                            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="status" value="Delivered">
                            <button class="btn-status finish">✅ Delivered</button>
                        </form>
                    </div>

                </div>
            <?php endwhile; ?>
            </div>

        <?php endif; ?>

        <footer style="margin-top: 50px;">
            &copy; 2025 Fuel On Driver Panel.
        </footer>
    </div>


    <!-- PHONE MODAL -->
    <div class="modal-backdrop" id="phoneModal" role="dialog" aria-hidden="true">
        <div class="modal">
            <h3>Customer Phone</h3>
            <p class="number" id="phoneNumber">+91 00000 00000</p>

            <div class="modal-actions">
                <button class="modal-btn btn-copy" id="copyNumberBtn"><i class="fa-regular fa-copy"></i> Copy</button>
                <a href="#" class="modal-btn btn-dial" id="callNowBtn"><i class="fa-solid fa-phone"></i> Call</a>
            </div>

            <button class="close-modal" id="closeModalBtn">Close</button>
        </div>
    </div>

    <!-- JS Logic -->
    <script>
        const modal = document.getElementById('phoneModal');
        const phoneNumberEl = document.getElementById('phoneNumber');
        const copyBtn = document.getElementById('copyNumberBtn');
        const callNowBtn = document.getElementById('callNowBtn');
        const closeBtn = document.getElementById('closeModalBtn');

        function showModal(phone) {
            const display = phone;
            const tel = 'tel:' + phone.replace(/\s+/g, '');
            phoneNumberEl.textContent = display;
            callNowBtn.setAttribute('href', tel);
            modal.style.display = 'flex';
        }

        function hideModal() {
            modal.style.display = 'none';
        }

        document.querySelectorAll('.show-phone').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const phone = this.getAttribute('data-phone');
                if (!phone) { alert('Phone number not available'); return; }
                showModal(phone);
            });
        });

        copyBtn.addEventListener('click', async function() {
            const text = phoneNumberEl.textContent.trim();
            try {
                await navigator.clipboard.writeText(text);
                copyBtn.innerHTML = '<i class="fa-solid fa-check"></i> Copied';
                setTimeout(() => copyBtn.innerHTML = '<i class="fa-regular fa-copy"></i> Copy', 1500);
            } catch (err) {
                alert('Copy failed: ' + text);
            }
        });

        closeBtn.addEventListener('click', hideModal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal) hideModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') hideModal();
        });
    </script>

</body>
</html>
