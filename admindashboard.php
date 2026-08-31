<?php
session_start();
include 'db.php';

// Protect admin dashboard
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

/* --------------------------------------------------------
   AUTO-CREATE drivers TABLE + driver_id COLUMN (SAFE)
---------------------------------------------------------*/
/* --------------------------------------------------------
   AUTO-CREATE drivers & driver_assignments TABLE (SAFE)
---------------------------------------------------------*/
$conn->query("
CREATE TABLE IF NOT EXISTS drivers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150),
  phone VARCHAR(50),
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  location VARCHAR(100)
) ENGINE=InnoDB;
");

// Create driver_assignments table
$conn->query("
CREATE TABLE IF NOT EXISTS driver_assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  driver_id INT NOT NULL,
  assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status VARCHAR(50) DEFAULT 'Assigned',
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE CASCADE
) ENGINE=InnoDB;
");

// Check if driver_id exists in orders table
$check_col = $conn->query("SHOW COLUMNS FROM orders LIKE 'driver_id'");
if($check_col && $check_col->num_rows > 0){
    // Migrate existing data
    $conn->query("INSERT INTO driver_assignments (order_id, driver_id, status) 
                  SELECT id, driver_id, 'Assigned' FROM orders WHERE driver_id IS NOT NULL");
    
    // Drop the column
    $conn->query("ALTER TABLE orders DROP COLUMN driver_id");
}

/* --------------------------------------------------------
   FLASH MESSAGE HANDLER
---------------------------------------------------------*/
function flash($m){
    $_SESSION['flash']=$m;
}

/* --------------------------------------------------------
   CSV EXPORT
---------------------------------------------------------*/
if(isset($_GET['export']) && $_GET['export']=="csv"){
    $sql="SELECT o.*, u.name AS user_name, d.name AS driver_name
          FROM orders o
          LEFT JOIN users u ON o.user_id=u.id
          LEFT JOIN driver_assignments da ON o.id=da.order_id AND da.status='Assigned'
          LEFT JOIN drivers d ON da.driver_id=d.id
          ORDER BY o.id DESC";
    $res=$conn->query($sql);

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=orders_".time().".csv");

    $out=fopen("php://output","w");

    $headers=[
        "id","user_id","user_name","fuel_type","quantity",
        "house_no","street","landmark","city","state","pincode",
        "mobile","latitude","longitude","delivery_date","delivery_time",
        "total_price","status","created_at","payment_method","driver_id","driver_name"
    ];
    fputcsv($out,$headers);

    while($r=$res->fetch_assoc()){
        $row=[];
        foreach($headers as $h){ $row[]=$r[$h] ?? ""; }
        fputcsv($out,$row);
    }
    fclose($out);
    exit();
}

/* --------------------------------------------------------
   POST ACTIONS
---------------------------------------------------------*/
if($_SERVER["REQUEST_METHOD"]=="POST"){

    /* UPDATE DRIVER */
    if($_POST['action']=="update_driver"){
        $id=$_POST['driver_id'];
        $name=$_POST['name'];
        $email=$_POST['email'];
        $phone=$_POST['phone'];
        $location=$_POST['location'];
        
        $stmt=$conn->prepare("UPDATE drivers SET name=?, email=?, phone=?, location=? WHERE id=?");
        $stmt->bind_param("ssssi",$name,$email,$phone,$location,$id);
        $stmt->execute();
        
        flash("Driver updated successfully.");
        header("Location: admindashboard.php");
        exit();
    }

    /* ADD DRIVER */
    if($_POST['action']=="add_driver"){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $phone=$_POST['phone'];
        $location=$_POST['location'];
        $pwd=$_POST['password'];

        if($name==""||$pwd==""){
            flash("Driver name & password required.");
        } else {
            $hashed=password_hash($pwd,PASSWORD_DEFAULT);
            $stmt=$conn->prepare("INSERT INTO drivers(name,email,phone,password,location) VALUES(?,?,?,?,?)");
            $stmt->bind_param("sssss",$name,$email,$phone,$hashed,$location);
            $stmt->execute();
            flash("Driver added successfully.");
        }
        header("Location: admindashboard.php");
        exit();
    }

    /* ASSIGN DRIVER */
    if($_POST['action']=="assign_driver"){
        $order_id=$_POST['order_id'];
        $driver_id=$_POST['driver_id'];

        // Remove any existing active assignment for this order
        $conn->query("DELETE FROM driver_assignments WHERE order_id=$order_id");

        if($driver_id==""){
            // Unassigning
            $stmt=$conn->prepare("UPDATE orders SET status='Pending' WHERE id=?");
            $stmt->bind_param("i",$order_id);
        } else {
            // Assigning new
            $stmt=$conn->prepare("INSERT INTO driver_assignments (order_id, driver_id, status) VALUES (?, ?, 'Assigned')");
            $stmt->bind_param("ii",$order_id,$driver_id);
            $stmt->execute();

            $stmt=$conn->prepare("UPDATE orders SET status='Driver Assigned' WHERE id=?");
            $stmt->bind_param("i",$order_id);
        }
        $stmt->execute();
        
        flash("Driver assignment updated.");
        header("Location: admindashboard.php");
        exit();
    }

    /* UPDATE STATUS */
    if($_POST['action']=="update_status"){
        $order_id=$_POST['order_id'];
        $status=$_POST['status'];

        $stmt=$conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->bind_param("si",$status,$order_id);
        $stmt->execute();

        flash("Order #$order_id status changed to $status");
        header("Location: admindashboard.php");
        exit();
    }

    /* REMOVE DRIVER */
    if($_POST['action']=="remove_driver"){
        $driver_id=$_POST['driver_id'];

        // Reset orders that were assigned to this driver
        $conn->query("UPDATE orders SET status='Pending' WHERE id IN (SELECT order_id FROM driver_assignments WHERE driver_id=$driver_id)");
        
        // Assignments will be deleted by CASCADE foreign key, but good to be explicit or safe
        $conn->query("DELETE FROM driver_assignments WHERE driver_id=$driver_id");
        $conn->query("DELETE FROM drivers WHERE id=$driver_id");

        flash("Driver removed.");
        header("Location: admindashboard.php");
        exit();
    }
}

/* FETCH STATS */
function fetch_count($conn,$sql){
    $res=$conn->query($sql);
    if($res){
        $row=$res->fetch_assoc();
        return (int)($row['c']??0);
    }
    return 0;
}

$stats=[
    "total_orders"      => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders"),
    "pending"           => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders WHERE status LIKE 'Pending%'"),
    "assigned"          => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders WHERE status LIKE 'Driver Assigned%'"),
    "out_for_delivery"  => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders WHERE status LIKE 'On the Way%'"),
    "delivered"         => fetch_count($conn,"SELECT COUNT(*) AS c FROM orders WHERE status LIKE 'Delivered%'"),
    "total_users"       => fetch_count($conn,"SELECT COUNT(*) AS c FROM users")
];

/* GET DRIVERS */
$drivers=[];
$d=$conn->query("SELECT * FROM drivers ORDER BY name ASC");
if(!$d){
    // If table doesn't exist or query failed, handle gracefully
    error_log("Driver Fetch Failed: ".$conn->error);
} else {
    while($dr=$d->fetch_assoc()){ $drivers[]=$dr; }
}

/* GET BUSY DRIVERS (Assigned to active orders) */
$busy_drivers = [];
$bd_sql = "SELECT DISTINCT driver_id FROM driver_assignments 
           WHERE status='Assigned' 
           AND order_id IN (SELECT id FROM orders WHERE status IN ('Driver Assigned', 'On the Way'))";
$bd_res = $conn->query($bd_sql);
if($bd_res){
    while($row = $bd_res->fetch_assoc()){
        $busy_drivers[] = $row['driver_id'];
    }
}

/* GET ORDERS */
$orders=[];
$sql="SELECT o.*, u.name AS user_name, d.name AS driver_name, da.driver_id AS assigned_driver_id
      FROM orders o
      LEFT JOIN users u ON o.user_id=u.id
      LEFT JOIN driver_assignments da ON o.id=da.order_id AND da.status='Assigned'
      LEFT JOIN drivers d ON da.driver_id=d.id
      ORDER BY o.id DESC";
$q=$conn->query($sql);
while($row=$q->fetch_assoc()){ $orders[]=$row; }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Fuel On</title>
    <!-- Premium Dark Theme -->
    <link rel="stylesheet" href="dashboard.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* ADMIN SPECIFIC STYLES OVERRIDE */
        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary-green);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .stat-num {
            font-size: 36px;
            font-weight: 700;
            color: var(--primary-green);
            margin: 10px 0;
            text-shadow: 0 0 20px rgba(76, 175, 80, 0.3);
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Layout for Driver Section */
        .driver-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .driver-section { grid-template-columns: 1fr; }
        }

        /* Table Overrides for Admin */
        .table {
            width: 100%;
            border-collapse: separate; 
            border-spacing: 0 8px; /* Row spacing */
        }
        
        .table th {
            font-size: 15px; /* Larger text */
            padding: 15px;
            color: rgba(255,255,255,0.8);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: rgba(0,0,0,0.2);
        }

        .table td {
            font-size: 15px; /* Larger text */
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            vertical-align: middle;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .table tr:hover td {
            background: rgba(255, 255, 255, 0.06);
        }
        
        /* Action Cell Layout - Stack buttons vertically */
        .action-cell {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 200px; /* Ensure enough width */
        }

        .action-cell form {
            display: flex;
            gap: 8px;
            align-items: center;
            width: 100%;
        }

        /* Larger Selects */
        select.mini-select {
            background: rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            padding: 8px 12px; /* Bigger padding */
            border-radius: 8px;
            font-size: 14px; /* Readable font */
            flex-grow: 1;
            cursor: pointer;
        }

        /* Larger Buttons */
        .mini-btn {
            padding: 8px 14px; /* Bigger button */
            font-size: 14px;
            border-radius: 8px;
            cursor: pointer;
            border: none;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-update { background: #2196F3; color: white; }
        .btn-update:hover { background: #1976D2; box-shadow: 0 0 15px rgba(33, 150, 243, 0.4); }

        .btn-delete { background: #F44336; color: white; }
        .btn-delete:hover { background: #D32F2F; box-shadow: 0 0 15px rgba(244, 67, 54, 0.4); }

        /* Status Badges - Make them pop */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
            text-align: center;
            min-width: 100px;
        }
        .status-pending { background: rgba(255, 152, 0, 0.2); color: #FF9800; border: 1px solid rgba(255, 152, 0, 0.3); }
        .status-assigned { background: rgba(33, 150, 243, 0.2); color: #2196F3; border: 1px solid rgba(33, 150, 243, 0.3); }
        .status-ontheway { background: rgba(156, 39, 176, 0.2); color: #E040FB; border: 1px solid rgba(156, 39, 176, 0.3); }
        .status-delivered { background: rgba(76, 175, 80, 0.2); color: #4CAF50; border: 1px solid rgba(76, 175, 80, 0.3); }

        /* Search Bar */
        .search-container {
            position: relative;
            margin-bottom: 20px;
        }
        .search-input {
            width: 100%;
            padding: 12px 45px 12px 20px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 30px;
            color: white;
            font-size: 15px;
            transition: 0.3s;
        }
        .search-input:focus {
            background: rgba(255,255,255,0.1);
            border-color: var(--primary-green);
            box-shadow: 0 0 15px rgba(76, 175, 80, 0.2);
            outline: none;
        }
        .search-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.5);
        }

        /* Modal */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(5px);
            display: none; justify-content: center; align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: #1a1a1a;
            border: 1px solid rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 20px;
            width: 90%; max-width: 400px;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .modal-close {
            position: absolute; top: 15px; right: 20px;
            background: none; border: none; color: #fff; font-size: 20px; cursor: pointer;
        }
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
                <i class="fa-solid fa-user-shield"></i> Fuel On Admin
            </div>
            <div class="user-profile">
                <a href="logout.php" class="btn-logout" style="color: #ff5252; text-decoration:none; font-weight:600;">
                    <i class="fa-solid fa-power-off"></i> Logout
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
        <?php if(isset($_SESSION['flash'])){ ?>
            <div style="background: rgba(76, 175, 80, 0.2); color: #4caf50; padding: 15px; border-radius: 10px; border: 1px solid #4caf50; margin-bottom: 20px; text-align: center;">
                <?= $_SESSION['flash']; unset($_SESSION['flash']); ?>
            </div>
        <?php } ?>

        <!-- 1. STATS GRID -->
        <h3 style="color:white; margin-bottom:20px; font-weight:600;">Overview</h3>
        <div class="admin-grid">
            <div class="stat-card">
                <i class="fa-solid fa-clipboard-list" style="font-size:24px; color:rgba(255,255,255,0.3);"></i>
                <div class="stat-num"><?= $stats['total_orders'] ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card">
                <i class="fa-regular fa-clock" style="font-size:24px; color:rgba(255,255,255,0.3);"></i>
                <div class="stat-num" style="color:#FFA726;"><?= $stats['pending'] ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-user-check" style="font-size:24px; color:rgba(255,255,255,0.3);"></i>
                <div class="stat-num" style="color:#29B6F6;"><?= $stats['assigned'] ?></div>
                <div class="stat-label">Assigned</div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-truck-fast" style="font-size:24px; color:rgba(255,255,255,0.3);"></i>
                <div class="stat-num" style="color:#AB47BC;"><?= $stats['out_for_delivery'] ?></div>
                <div class="stat-label">On The Way</div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-check-circle" style="font-size:24px; color:rgba(255,255,255,0.3);"></i>
                <div class="stat-num"><?= $stats['delivered'] ?></div>
                <div class="stat-label">Delivered</div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-users" style="font-size:24px; color:rgba(255,255,255,0.3);"></i>
                <div class="stat-num" style="color:#fff;"><?= $stats['total_users'] ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>

        <!-- 2. DRIVER MANAGEMENT -->
        <div class="driver-section">
            
            <!-- Add Driver Form -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-user-plus"></i> Add New Driver</h3>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="add_driver">
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                        <div class="form-group">
                            <label>Name</label>
                            <input class="glass-input" type="text" name="name" placeholder="Driver Name" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input class="glass-input" type="text" name="phone" placeholder="Phone Number">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input class="glass-input" type="email" name="email" placeholder="Email Address">
                        </div>
                        <div class="form-group">
                            <label>Location</label>
                            <input class="glass-input" type="text" name="location" placeholder="Base Location (e.g. Ayoor)">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input class="glass-input" type="password" name="password" placeholder="Set Password" required>
                        </div>
                    </div>
                    <button class="order-btn" style="margin-top:20px; padding:10px;">
                        Add Driver <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </div>

            <!-- Drivers List -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-id-card"></i> Registered Drivers</h3>
                </div>
                <!-- Search Bar -->
                <div class="search-container" style="padding: 0 20px;">
                    <input type="text" id="driverSearch" class="search-input" placeholder="Search drivers by name or location...">
                    <i class="fa-solid fa-search search-icon"></i>
                </div>
                <div class="table-container" style="max-height: 250px; overflow-y:auto;">
                    <?php if(empty($drivers)){ echo "<p style='text-align:center; color:rgba(255,255,255,0.5); padding:20px;'>No drivers found.</p>"; } else { ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th>Contact</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($drivers as $dr){ ?>
                                <tr>
                                    <td><?= $dr['name'] ?></td>
                                    <td><?= $dr['location'] ?? '<i>N/A</i>' ?></td>
                                    <td><?= $dr['phone'] ?: $dr['email'] ?></td>
                                    <td class="action-cell">
                                        <div style="display:flex; gap:5px;">
                                            <!-- Edit Button -->
                                            <button type="button" class="mini-btn btn-update" style="background:#FFA726;" 
                                                onclick='openEditModal(<?= htmlspecialchars(json_encode($dr), ENT_QUOTES) ?>)'>
                                                <i class="fa-solid fa-pen"></i>
                                            </button>

                                            <!-- Delete Button -->
                                            <form method="POST" onsubmit="return confirm('Delete driver?')" style="margin:0;">
                                                <input type="hidden" name="action" value="remove_driver">
                                                <input type="hidden" name="driver_id" value="<?= $dr['id'] ?>">
                                                <button class="mini-btn btn-delete"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } ?>
                </div>
            </div>

        </div>

        <!-- 3. ORDER MANAGEMENT -->
        <h3 style="color:white; margin-bottom:20px; font-weight:600;"><i class="fa-solid fa-list"></i> Order Management</h3>
        <div class="card" style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>User</th>
                        <th>Fuel</th>
                        <th>Location</th>
                        <th>Date/Time</th>
                        <th>Mobile</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Driver</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $o){ ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= $o['user_name'] ?></td>
                        <td style="color:var(--primary-green); font-weight:600;"><?= $o['fuel_type'] ?> <span style="font-size:11px; color:rgba(255,255,255,0.5);"><?= $o['quantity'] ?>L</span></td>
                        <td><small><?= $o['house_no']." ".$o['street'].", ".$o['city'] ?></small></td>
                        <td><small><?= $o['delivery_date'] ?><br><?= $o['delivery_time'] ?></small></td>
                        <td><?= $o['mobile'] ?></td>
                        <td><?= $o['payment_method'] ?></td>
                        
                        <!-- Status Badge -->
                        <td>
                            <?php 
                              $s=strtolower($o['status']);
                              $cls = str_contains($s,"deliver")?"status-delivered":
                                     (str_contains($s,"way")?"status-ontheway":
                                     (str_contains($s,"assign")?"status-assigned":"status-pending"));
                            ?>
                            <span class="status-badge <?= $cls ?>"><?= $o['status'] ?></span>
                        </td>

                        <td><?= $o['driver_name'] ?? "<span style='opacity:0.3'>--</span>" ?></td>

                        <td class="action-cell">
                            
                            <!-- Assign Driver -->
                            <form method="POST">
                                <input type="hidden" name="action" value="assign_driver">
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select class="mini-select" name="driver_id">
                                    <option value="">-- Assign --</option>
                                    <?php foreach($drivers as $dr){ 
                                        // Check availability
                                        $is_busy = in_array($dr['id'], $busy_drivers);
                                        $is_current = ($o['assigned_driver_id'] == $dr['id']);
                                        
                                        // Styling logic
                                        $disabled = ($is_busy && !$is_current) ? "disabled" : "";
                                        $loc = !empty($dr['location']) ? " (" . $dr['location'] . ")" : "";
                                        $display_text = $dr['name'] . $loc;
                                        $style = "padding: 5px; background: #222; color: #fff;"; // Default style
                                        
                                        if($is_current) {
                                            $display_text = "✅ " . $dr['name'] . $loc . " (Current)";
                                            $style = "padding: 5px; background: #1b5e20; color: #fff; font-weight: bold;"; // Greenish background for current
                                        } elseif($is_busy) {
                                            $display_text = "⛔ " . $dr['name'] . $loc . " (Busy)";
                                            $style = "padding: 5px; background: #2a2a2a; color: #777; font-style: italic;"; // Dimmed for busy
                                        } else {
                                            // Available
                                            $display_text = "🟢 " . $dr['name'] . $loc;
                                        }
                                    ?>
                                        <option value="<?= $dr['id'] ?>" <?= $is_current ? "selected" : "" ?> <?= $disabled ?> style="<?= $style ?>">
                                            <?= $display_text ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <button class="mini-btn btn-update" title="Assign"><i class="fa-solid fa-user-tag"></i></button>
                            </form>

                            <!-- Update Status -->
                            <form method="POST" style="margin-top:5px;">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select class="mini-select" name="status">
                                    <option>Pending</option>
                                    <option>Driver Assigned</option>
                                    <option>On the Way</option>
                                    <option>Delivered</option>
                                    <option>Cancelled</option>
                                </select>
                                <button class="mini-btn btn-update" style="background:#4caf50;" title="Update Status"><i class="fa-solid fa-rotate"></i></button>
                            </form>

                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div style="text-align:right; margin-top:20px;">
             <a href="admindashboard.php?export=csv" class="btn-logout" style="background: var(--primary-green); color:black; border:none; text-decoration:none; padding:10px 20px; font-size:14px; display:inline-block;">
                <i class="fa-solid fa-file-csv"></i> Export Data
             </a>
        </div>

        <footer style="margin-top: 50px;">
            &copy; 2025 Fuel On Admin Panel.
        </footer>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal-overlay">
        <div class="modal-content">
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
            <h3 style="color:white; margin-bottom:20px;">Edit Driver</h3>
            <form method="POST">
                <input type="hidden" name="action" value="update_driver">
                <input type="hidden" name="driver_id" id="edit_id">
                
                <div class="form-group" style="margin-bottom:15px;">
                    <label>Name</label>
                    <input class="glass-input" type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group" style="margin-bottom:15px;">
                    <label>Location</label>
                    <input class="glass-input" type="text" name="location" id="edit_location">
                </div>
                <div class="form-group" style="margin-bottom:15px;">
                    <label>Phone</label>
                    <input class="glass-input" type="text" name="phone" id="edit_phone">
                </div>
                <div class="form-group" style="margin-bottom:20px;">
                    <label>Email</label>
                    <input class="glass-input" type="email" name="email" id="edit_email">
                </div>
                
                <button class="order-btn" style="width:100%; padding:10px;">Update Driver</button>
            </form>
        </div>
    </div>

    <script>
        // Search Filter
        document.getElementById('driverSearch').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('.table tbody tr');
            
            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });

        // Edit Modal
        function openEditModal(driver) {
            document.getElementById('edit_id').value = driver.id;
            document.getElementById('edit_name').value = driver.name;
            document.getElementById('edit_location').value = driver.location || "";
            document.getElementById('edit_phone').value = driver.phone;
            document.getElementById('edit_email').value = driver.email;
            
            document.getElementById('editModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Close modal on outside click
        window.onclick = function(event) {
            let modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>
