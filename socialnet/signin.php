<?php include('../db.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $res = $conn->query("SELECT * FROM account WHERE username='$user'");
    $u = $res->fetch_assoc();
    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['username'] = $u['username'];
        header("Location: /socialnet/index.php");
    } else { echo "Invalid Login"; }
}
?>
<form method="POST">
    <h1>Sign In</h1>
    <input name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Sign In</button>
</form>
