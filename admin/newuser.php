<?php include('../db.php'); 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = $_POST['username'];
    $f = $_POST['fullname'];
    $p = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $conn->query("INSERT INTO account (username, fullname, password) VALUES ('$u', '$f', '$p')");
    echo "User created! <a href='/socialnet/signin.php'>Go to Login</a>";
}
?>
<form method="POST">
    <input name="username" placeholder="Username" required>
    <input name="fullname" placeholder="Full Name" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Create User</button>
</form>
