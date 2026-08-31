<?php
session_start();

/* ===== ERROR REPORTING (REMOVE AFTER TESTING) ===== */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/* ===== DB CONNECTION ===== */
include 'db.php';

if (!$conn) {
    die("Database connection failed.");
}

/* ===== DEFAULT ALERT VALUES (VERY IMPORTANT) ===== */
$alertType = "error";
$alertTitle = "Invalid Request";
$alertMessage = "Something went wrong. Please try again.";
$redirectUrl = "login.php";
$iconColor = "#d32f2f";

/* ===== ALLOW ONLY POST ===== */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

/* ===== GET INPUTS SAFELY ===== */
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    $alertTitle = "Missing Details";
    $alertMessage = "Email and password are required.";
} else {

    /* ===== CHECK USER ===== */
    $email = mysqli_real_escape_string($conn, $email);
    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Database Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        /* ===== VERIFY PASSWORD ===== */
        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            $alertType = "success";
            $alertTitle = "Welcome Back!";
            $alertMessage = "Login successful. Redirecting to your dashboard...";
            $redirectUrl = "userhome.php";
            $iconColor = "#2c7a36";

        } else {
            $alertType = "error";
            $alertTitle = "Access Denied";
            $alertMessage = "Incorrect password. Please try again.";
            $redirectUrl = "login.php";
            $iconColor = "#d32f2f";
        }

    } else {
        $alertType = "info";
        $alertTitle = "Account Not Found";
        $alertMessage = "No account found with this email.";
        $redirectUrl = "register.php";
        $iconColor = "#1976D2";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Processing...</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#155e30,#2c7a36);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:0;
}
.premium-popup{
    border-radius:25px!important;
    padding:30px!important;
    background:#fff!important;
    box-shadow:0 25px 60px rgba(0,0,0,.4)!important;
}
.premium-button{
    border-radius:50px!important;
    padding:12px 35px!important;
    font-weight:600!important;
}
</style>
</head>
<body>

<script>
Swal.fire({
    icon: '<?php echo $alertType; ?>',
    title: '<?php echo $alertTitle; ?>',
    text: '<?php echo $alertMessage; ?>',
    iconColor: '<?php echo $iconColor; ?>',
    confirmButtonColor: '<?php echo $iconColor; ?>',
    confirmButtonText: 'Continue',
    timer: <?php echo ($alertType === "success") ? 2000 : 'null'; ?>,
    showConfirmButton: <?php echo ($alertType === "success") ? 'false' : 'true'; ?>
}).then(() => {
    window.location.href = '<?php echo $redirectUrl; ?>';
});
</script>

</body>
</html>
