<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="card">
    <h1>Welcome, <?php echo htmlspecialchars($name); ?>!</h1>
    <p>Your recovery dashboard is ready. Track your rest, hydration, and training here.</p>
    <a href="logout.php"><button>Log Out</button></a>
  </div>
</body>
</html>