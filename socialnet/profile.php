<?php include('../db.php'); checkLogin();
include('menu.php');
$owner = $_GET['owner'] ?? $_SESSION['username'];
$res = $conn->query("SELECT * FROM account WHERE username='$owner'");
$u = $res->fetch_assoc();

if ($u) {
    echo "<h2>Profile of " . htmlspecialchars($u['fullname']) . "</h2>";
    echo "<p><strong>Username:</strong> " . htmlspecialchars($u['username']) . "</p>";
    echo "<p><strong>Bio:</strong> " . nl2br(htmlspecialchars($u['description'])) . "</p>";
} else {
    echo "User not found.";
}
?>
