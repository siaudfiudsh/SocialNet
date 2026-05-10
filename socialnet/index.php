<?php include('../db.php'); checkLogin(); 
$me = $conn->query("SELECT * FROM account WHERE id=".$_SESSION['user_id'])->fetch_assoc();
include('menu.php');
?>
<h1>Welcome, <?php echo $me['fullname']; ?></h1>
<h3>Users List:</h3>
<ul>
<?php
$others = $conn->query("SELECT username FROM account");
while($row = $others->fetch_assoc()) {
    echo "<li><a href='profile.php?owner=".$row['username']."'>".$row['username']."</a></li>";
}
?>
</ul>
