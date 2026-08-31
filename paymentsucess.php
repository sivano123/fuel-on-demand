<?php
session_start();
include 'db.php';
include 'razorpay_config.php'; // Include Razorpay credentials

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Prevent double submission
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// 1️⃣ First Visit: POST from payment page
if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)){
    
    $order = $_SESSION['order_data'];

    // Update payment method from POST
    $order['payment_method'] = $_POST['payment_method'];
    $_SESSION['order_data'] = $order;

    // -------------------------------------------------------------
    // RAZORPAY VERIFICATION
    // -------------------------------------------------------------
    if ($order['payment_method'] == 'Credit Card' || $order['payment_method'] == 'UPI') {
        if (!empty($_POST['razorpay_payment_id']) && !empty($_POST['razorpay_signature'])) {
            $razorpay_payment_id = $_POST['razorpay_payment_id'];
            $razorpay_order_id = $_POST['razorpay_order_id'];
            $razorpay_signature = $_POST['razorpay_signature'];

            $generated_signature = hash_hmac('sha256', $razorpay_order_id . "|" . $razorpay_payment_id, RAZORPAY_KEY_SECRET);

            if ($generated_signature == $razorpay_signature) {
                // Payment Successful
                // Continue to insert order
            } else {
                echo "<h3>Payment Verification Failed! Signature mismatch.</h3>";
                echo "<a href='payment.php'>Try Again</a>";
                exit();
            }
        } else {
            echo "<h3>Invalid Access. Payment details missing.</h3>";
            echo "<a href='payment.php'>Go Back</a>";
            exit();
        }
    }
    // -------------------------------------------------------------

    $user_id = $_SESSION['user_id'];
    $fuel_type = $order['fuelType'];
    $quantity = $order['quantity'];
    $total_price = $order['price'];
    $payment_method = $order['payment_method'];

    // address fields
    $house_no = $order['house_no'] ?? '';
    $street = $order['street'] ?? '';
    $landmark = $order['landmark'] ?? '';
    $city = $order['city'] ?? '';
    $state = $order['state'] ?? '';
    $pincode = $order['pincode'] ?? '';
    $mobile = $order['mobile'] ?? '';
    $latitude = $order['latitude'] ?? 0;
    $longitude = $order['longitude'] ?? 0;
    $delivery_date = $order['delivery_date'] ?? '';
    $delivery_time = $order['delivery_time'] ?? '';

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders 
    (user_id,fuel_type,quantity,house_no,street,landmark,city,state,pincode,mobile,latitude,longitude,delivery_date,delivery_time,total_price,payment_method) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("isdsssssssddssds",
        $user_id,$fuel_type,$quantity,$house_no,$street,$landmark,$city,$state,
        $pincode,$mobile,$latitude,$longitude,$delivery_date,$delivery_time,$total_price,
        $payment_method
    );

    $stmt->execute();

    $new_order_id = $stmt->insert_id;

    // Redirect to stop duplication
    header("Location: paymentsucess.php?order_id=" . $new_order_id);
    exit();
}

// 2️⃣ Second Visit: Display success page only
if(!isset($_GET['order_id'])){
    header("Location: userhome.php");
    exit();
}

$order_id = $_GET['order_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success | Fuel On</title>
    <!-- Premium Dark Theme -->
    <link rel="stylesheet" href="dashboard.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        .success-wrapper {
            max-width: 500px;
            margin: 80px auto;
            text-align: center;
        }

        .success-card {
            background: rgba(20, 20, 20, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(76, 175, 80, 0.3);
            border-radius: 30px;
            padding: 50px 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            animation: zoomIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes zoomIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        /* Animated Checkmark */
        .checkmark-circle {
            width: 100px;
            height: 100px;
            background: rgba(76, 175, 80, 0.1);
            border-radius: 50%;
            margin: 0 auto 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--primary-green);
            box-shadow: 0 0 30px rgba(76, 175, 80, 0.2);
            animation: pulse-green 2s infinite;
        }

        @keyframes pulse-green {
            0% { box-shadow: 0 0 0 0 rgba(76, 175, 80, 0.4); }
            70% { box-shadow: 0 0 0 20px rgba(76, 175, 80, 0); }
            100% { box-shadow: 0 0 0 0 rgba(76, 175, 80, 0); }
        }

        .check-icon {
            font-size: 50px;
            color: var(--primary-green);
            opacity: 0;
            animation: checkReveal 0.5s 0.6s forwards; /* Delay to sync with card zoom */
        }

        @keyframes checkReveal {
            from { transform: scale(0); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        h2 {
            font-size: 32px;
            margin-bottom: 10px;
            color: white;
            font-weight: 700;
        }

        p {
            color: rgba(255,255,255,0.7);
            font-size: 16px;
            margin-bottom: 30px;
        }

        .order-id-badge {
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 20px;
            border-radius: 20px;
            font-family: monospace;
            font-size: 18px;
            color: var(--primary-green);
            border: 1px dashed rgba(76, 175, 80, 0.5);
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
        }

        .btn {
            padding: 15px 30px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: var(--primary-green);
            color: black;
            box-shadow: 0 5px 20px rgba(76, 175, 80, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            background: white;
            box-shadow: 0 10px 30px rgba(76, 175, 80, 0.5);
        }

        .btn-outline {
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
        }
        .btn-outline:hover {
            border-color: white;
            background: rgba(255,255,255,0.05);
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
                <i class="fa-solid fa-gas-pump"></i> Fuel On
            </div>
        </header>

        <div class="success-wrapper">
            <div class="success-card">
                
                <div class="checkmark-circle">
                    <i class="fa-solid fa-check check-icon"></i>
                </div>

                <h2>Payment Successful!</h2>
                <p>Your order has been placed securely.</p>
                
                <div style="margin: 20px 0;">
                    <span class="order-id-badge">Order #<?= $order_id ?></span>
                </div>

                <p style="font-size: 14px; margin-top: 20px;">
                    A confirmation email has been sent to you.<br>
                    Our delivery partner will contact you shortly.
                </p>

                <div class="btn-group">
                    <a href="myorders.php" class="btn btn-outline">
                        <i class="fa-solid fa-list-check"></i> My Orders
                    </a>
                    <a href="userhome.php" class="btn btn-primary">
                        <i class="fa-solid fa-house"></i> Home
                    </a>
                </div>

            </div>
        </div>

        <footer>
            &copy; 2025 Fuel On. Premium Delivery.
        </footer>
    </div>

    <!-- 3D Tilt for Success Card -->
    <script>
        const card = document.querySelector('.success-card');
        document.addEventListener('mousemove', (e) => {
            const x = (window.innerWidth / 2 - e.pageX) / 40;
            const y = (window.innerHeight / 2 - e.pageY) / 40;
            card.style.transform = `rotateY(${x}deg) rotateX(${y}deg)`;
        });
    </script>
</body>
</html>
