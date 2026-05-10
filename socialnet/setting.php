<?php include('../db.php'); checkLogin();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $desc = $conn->real_escape_string($_POST['description']);
    $conn->query("UPDATE account SET description='$desc' WHERE id=".$_SESSION['user_id']);
    header("Location: /socialnet/profile.php");
    exit();
}
$me = $conn->query("SELECT description FROM account WHERE id=".$_SESSION['user_id'])->fetch_assoc();
include('menu.php');
?>
<h2>Edit Profile</h2>
<form method="POST">
    <textarea name="description" rows="5" cols="40" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($me['description']); ?></textarea><br><br>
    <button type="submit">Save Changes</button>
</form>
