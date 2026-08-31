<?php
session_start();

// 🔥 Prevent multiple payment when refreshing
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

include 'db.php';
include 'razorpay_config.php'; // Include Razorpay credentials

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "GET" && !empty($_GET)){
    $_SESSION['order_data'] = $_GET;
}

if(!isset($_SESSION['order_data'])){
    echo "<script>alert('No order data found. Please place an order first.'); window.location.href='order.html';</script>";
    exit();
}

$order = $_SESSION['order_data'];
$amount = $order['price']; // Amount in Rupees

// ---------------------------------------------------------
// 1️⃣ Create Razorpay Order ID via cURL (No Composer SDK)
// ---------------------------------------------------------
$razorpay_order_id = null;
$error_msg = "";

if ($amount > 0) {
    $api_key = RAZORPAY_KEY_ID;
    $api_secret = RAZORPAY_KEY_SECRET;

    $orderData = [
        'receipt'         => 'rcptid_' . time(),
        'amount'          => $amount * 100, // Amount in paise
        'currency'        => 'INR',
        'payment_capture' => 1 // Auto capture
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/orders');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($orderData));
    curl_setopt($ch, CURLOPT_USERPWD, $api_key . ':' . $api_secret);

    $result = curl_exec($ch);
    if (curl_errno($ch)) {
        $error_msg = 'Error:' . curl_error($ch);
    }
    curl_close($ch);

    $response = json_decode($result, true);
    if (isset($response['id'])) {
        $razorpay_order_id = $response['id'];
    } else {
        // Handle error (e.g., auth failure)
        $error_msg = isset($response['error']['description']) ? $response['error']['description'] : "Error creating Razorpay order";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment | Fuel On</title>
    <!-- Premium Dark Theme CSS -->
    <link rel="stylesheet" href="dashboard.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* Page Specific Overrides */
        .payment-wrapper {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .payment-card {
            background: rgba(20, 20, 20, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            animation: fadeInUp 0.8s ease-out;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.8);
            font-size: 15px;
        }
        
        .summary-row:last-child {
            border-bottom: none;
        }

        .total-row {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px dashed rgba(255,255,255,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-size: 18px;
            font-weight: 600;
        }

        .total-amount {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-green);
            text-shadow: 0 0 20px rgba(76, 175, 80, 0.4);
        }

        /* Payment Options Grid */
        .payment-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 30px 0;
        }

        .option-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 20px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .option-card:hover {
            background: rgba(76, 175, 80, 0.1);
            border-color: var(--primary-green);
            transform: translateY(-5px);
        }

        .option-card.selected {
            background: linear-gradient(135deg, var(--dark-green), #1b8d50);
            border-color: #4caf50;
            box-shadow: 0 10px 25px rgba(27, 141, 80, 0.3);
        }

        .option-card i {
            font-size: 28px;
            margin-bottom: 10px;
            color: var(--primary-green);
            transition: 0.3s;
        }

        .option-card.selected i {
            color: white;
            transform: scale(1.2);
        }

        .option-card span {
            font-size: 12px;
            font-weight: 500;
            color: rgba(255,255,255,0.7);
        }

        .option-card.selected span {
            color: white;
        }

        /* Pay Button */
        .pay-btn {
            background: var(--primary-green);
            color: black;
            font-weight: 700;
            width: 100%;
            padding: 18px;
            border-radius: 12px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 0 20px rgba(76, 175, 80, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .pay-btn:hover {
            background: #fff;
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.5);
            transform: scale(1.02);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: rgba(255,255,255,0.4);
            font-size: 14px;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-link:hover {
            color: white;
        }
    </style>
</head>
<body>

    <!-- Parallax Background Orbs -->
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>
    <div class="bg-orb orb-3"></div>

    <div class="dashboard-wrapper">
        
        <!-- Header (Home Only) -->
        <header>
            <div class="logo">
                <i class="fa-solid fa-gas-pump"></i> Fuel On
            </div>
            <nav>
                <a href="userhome.php" class="active"><i class="fa-solid fa-house-chimney"></i> Home</a>
            </nav>
        </header>

        <!-- Payment Glass Card -->
        <div class="payment-wrapper">
            <div class="payment-card" id="tiltCard">
                
                <div style="text-align: center; margin-bottom: 30px;">
                    <div style="width: 70px; height: 70px; background: rgba(76,175,80,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                        <i class="fa-solid fa-wallet" style="font-size: 30px; color: var(--primary-green);"></i>
                    </div>
                    <h2 style="font-size: 24px;">Confirm Payment</h2>
                    <p style="color: rgba(255,255,255,0.5); font-size: 14px;">Secure SSL Encrypted Transaction</p>
                </div>

                <?php if($error_msg): ?>
                    <div style="background: rgba(255, 82, 82, 0.1); border: 1px solid rgba(255, 82, 82, 0.3); color: #ff5252; padding: 15px; border-radius: 12px; margin-bottom: 25px; text-align: center; font-size: 14px;">
                        <i class="fa-solid fa-circle-exclamation"></i> <?= $error_msg ?>
                    </div>
                <?php endif; ?>

                <div class="summary-box">
                    <div class="summary-row">
                        <span>Fuel Type</span>
                        <strong style="text-transform: capitalize;"><?= $order['fuelType'] ?></strong>
                    </div>
                    <div class="summary-row">
                        <span>Quantity</span>
                        <strong><?= $order['quantity'] ?> Litres</strong>
                    </div>
                    <?php if(isset($order['delivery_date'])): ?>
                    <div class="summary-row">
                        <span>Delivery</span>
                        <strong><?= $order['delivery_date'] ?> @ <?= $order['delivery_time'] ?></strong>
                    </div>
                    <?php endif; ?>
                    
                    <div class="total-row">
                        <span class="total-label">Total to Pay</span>
                        <span class="total-amount">₹<?= $order['price'] ?></span>
                    </div>
                </div>

                <form action="paymentsucess.php" method="POST" id="paymentForm">
                    <!-- Data Passthrough -->
                    <input type="hidden" name="fuelType" value="<?= $order['fuelType'] ?>">
                    <input type="hidden" name="quantity" value="<?= $order['quantity'] ?>">
                    <input type="hidden" name="price" value="<?= $order['price'] ?>">
                    
                    <!-- Payment Method -->
                    <input type="hidden" name="payment_method" id="payment_method" required>

                    <!-- Razorpay Data -->
                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                    <input type="hidden" name="razorpay_signature" id="razorpay_signature">

                    <p style="margin-top: 30px; color: rgba(255,255,255,0.6); font-size: 13px; font-weight: 500;">SELECT PAYMENT METHOD</p>
                    
                    <div class="payment-options">
                        <div class="option-card" data-method="Credit Card">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>Card</span>
                        </div>
                        <div class="option-card" data-method="UPI">
                            <i class="fa-brands fa-google-pay"></i>
                            <span>UPI / Apps</span>
                        </div>
                        <div class="option-card" data-method="Cash on Delivery">
                            <i class="fa-solid fa-money-bill-wave"></i>
                            <span>Cash</span>
                        </div>
                    </div>

                    <button type="submit" class="pay-btn" id="payBtn">
                        Pay ₹<?= $order['price'] ?> <i class="fa-solid fa-arrow-right" style="margin-left: 8px;"></i>
                    </button>

                    <a href="javascript:history.back()" class="back-link"><i class="fa-solid fa-arrow-left"></i> Go Back to Edit Order</a>
                </form>

            </div>
        </div>

        <footer>
            &copy; 2025 Fuel On. Premium Fuel Delivery Service.
        </footer>

    </div>

    <!-- Razorpay Scripts -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        // 1. Selector Logic
        const cards = document.querySelectorAll('.option-card');
        const paymentInput = document.getElementById('payment_method');
        const form = document.getElementById('paymentForm');

        cards.forEach(card => {
            card.addEventListener('click', () => {
                cards.forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');
                paymentInput.value = card.dataset.method;
            });
        });

        // 2. Razorpay & Submit Logic
        const razorpayKey = "<?= RAZORPAY_KEY_ID ?>";
        const razorpayOrderId = "<?= $razorpay_order_id ?>";
        const amount = <?= $amount * 100 ?>; // paise
        const currency = "INR";
        const userName = "Customer"; 
        const userEmail = "customer@fuelon.in"; 
        const userContact = "9999999999";

        form.addEventListener('submit', function(e) {
            const method = paymentInput.value;
            
            if (!method) {
                e.preventDefault();
                alert("Please select a payment method first.");
                return;
            }

            if (method === 'Credit Card' || method === 'UPI') {
                e.preventDefault(); // Stop normal submit

                if (!razorpayOrderId) {
                    alert('System Error: Could not generate Payment ID. Please contact support or try Cash on Delivery.');
                    return;
                }

                var options = {
                    "key": razorpayKey, 
                    "amount": amount, 
                    "currency": currency,
                    "name": "Fuel On",
                    "description": "Fuel Order Payment",
                    "image": "https://cdn-icons-png.flaticon.com/512/2964/2964514.png", // Nice Gas Pump Icon
                    "order_id": razorpayOrderId, 
                    "handler": function (response){
                        // Success Handler
                        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                        document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                        document.getElementById('razorpay_signature').value = response.razorpay_signature;
                        
                        // Submit Form
                        form.submit();
                    },
                    "prefill": {
                        "name": userName,
                        "email": userEmail,
                        "contact": userContact
                    },
                    "theme": {
                        "color": "#4caf50"
                    },
                    "modal": {
                        "ondismiss": function(){
                            // Handle if user closes popup
                            console.log('Payment popup closed');
                        }
                    }
                };
                
                var rzp1 = new Razorpay(options);
                rzp1.on('payment.failed', function (response){
                    alert("Payment Failed: " + response.error.description);
                });
                rzp1.open();

            } else {
                // COD -> Let form submit naturally
            }
        });

        // 3. 3D Tilt Effect
        const card = document.getElementById('tiltCard');
        document.addEventListener('mousemove', (e) => {
            const x = (window.innerWidth / 2 - e.pageX) / 40;
            const y = (window.innerHeight / 2 - e.pageY) / 40;
            card.style.transform = `rotateY(${x}deg) rotateX(${y}deg)`;
        });
    </script>
</body>
</html>
