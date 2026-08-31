<?php
session_start();
include 'db.php';

if(!isset($_SESSION['driver_id'])){
    header("Location: driverlogin.php");
    exit();
}

$order_id = $_POST['order_id'];
$status = $_POST['status'];

$stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $order_id);
$stmt->execute();

echo "<script>alert('Status updated successfully!');window.location='driverdash.php';</script>";
?>
