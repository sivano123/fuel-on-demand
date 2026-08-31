<?php
session_start();
include 'db.php';

// Check login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fuel_type = $_POST['fuelType'];
    $quantity = $_POST['quantity'];
    $house_no = $_POST['houseNo'];
    $street = $_POST['street'];
    $landmark = $_POST['landmark'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];
    $mobile = $_POST['mobile'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $delivery_date = $_POST['deliveryDate'];
    $delivery_time = $_POST['deliveryTime'];

    $price_per_litre = ($fuel_type == 'diesel') ? 90 : 100;
    $total_price = $quantity * $price_per_litre;

    $query = "INSERT INTO orders (user_id, fuel_type, quantity, total_price, house_no, street, landmark, city, state, pincode, mobile, latitude, longitude, delivery_date, delivery_time, status)
              VALUES ('$user_id', '$fuel_type', '$quantity', '$total_price', '$house_no', '$street', '$landmark', '$city', '$state', '$pincode', '$mobile', '$latitude', '$longitude', '$delivery_date', '$delivery_time', 'Pending')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Order placed successfully!'); window.location.href='my_orders.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error placing order. Please try again.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Place Order | Fuel On</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="order.css">
<style>
#latitude, #longitude {
  width: 150px;
  padding: 5px;
  margin: 5px 0;
}
#getLocationBtn {
  padding: 8px 15px;
  background-color: #4CAF50;
  color: white;
  border: none;
  cursor: pointer;
  border-radius: 8px;
}
#getLocationBtn:hover {
  background-color: #2c7a36;
}
.order-btn {
  background-color: #4CAF50;
  color: white;
  border: none;
  border-radius: 30px;
  padding: 12px 25px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s;
}
.order-btn:hover {
  background-color: #2c7a36;
}
</style>
</head>
<body>

<header class="navbar">
    <div class="logo">
      <i class="fa-solid fa-gas-pump logo-icon"></i> Fuel On
    </div> 
    <nav class="nav-links">
        <a href="index.html">Home</a>
        <a href="place_order.php" class="active">Order</a>
        <a href="my_orders.php">My Orders</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="order-container">
  <section class="order-form-section">
    <h2><i class="fa-solid fa-gas-pump"></i> Place Your Fuel Order</h2>
    <p class="section-subtitle">Fill in your details to get fuel delivered to your doorstep.</p>

    <form class="order-form" method="POST" action="">
      <!-- Fuel Type & Quantity -->
      <div class="form-group">
        <label>Fuel Type</label>
        <select name="fuelType" required>
          <option value="">-- Select Fuel Type --</option>
          <option value="petrol">Petrol</option>
          <option value="diesel">Diesel</option>
        </select>
      </div>
      <div class="form-group">
        <label>Quantity (in Litres)</label>
        <input type="number" name="quantity" placeholder="Enter litres" min="1" required>
      </div>

      <!-- Address -->
      <h3>Delivery Address</h3>
      <div class="form-group"><label>House No / Building Name</label><input type="text" name="houseNo" required></div>
      <div class="form-group"><label>Street</label><input type="text" name="street" required></div>
      <div class="form-group"><label>Landmark</label><input type="text" name="landmark" required></div>
      <div class="form-group"><label>City</label><input type="text" name="city" required></div>
      <div class="form-group"><label>State</label><input type="text" name="state" required></div>
      <div class="form-group"><label>Pincode</label><input type="text" name="pincode" maxlength="6" required></div>
      <div class="form-group"><label>Mobile</label><input type="tel" name="mobile" maxlength="10" required></div>

      <!-- Location -->
      <div class="form-group">
        <button type="button" id="getLocationBtn"><i class="fa-solid fa-location-dot"></i> Use My Current Location</button>
        <p style="font-size:14px; color:green; margin-top:5px;">
          Latitude: <input type="text" id="latitude" name="latitude" readonly required>
          Longitude: <input type="text" id="longitude" name="longitude" readonly required>
        </p>
      </div>

      <!-- Delivery Schedule -->
      <h3>Delivery Schedule</h3>
      <div class="form-group"><label>Delivery Date</label><input type="date" name="deliveryDate" required></div>
      <div class="form-group"><label>Delivery Time</label><input type="time" name="deliveryTime" min="08:00" max="20:00" required></div>

      <button type="submit" class="order-btn"><i class="fa-solid fa-check"></i> Confirm Order</button>
    </form>
  </section>
</main>

<footer>
  <p>&copy; 2025 Fuel On. All rights reserved.</p>
</footer>

<script>
document.getElementById('getLocationBtn').addEventListener('click', () => {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(pos => {
      document.getElementById('latitude').value = pos.coords.latitude;
      document.getElementById('longitude').value = pos.coords.longitude;
    }, () => {
      alert('Could not fetch location. Enter manually.');
    });
  } else {
    alert('Geolocation not supported in this browser.');
  }
});
</script>

</body>
</html>
