
<?php
require_once __DIR__ . '/db.php';

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    $_SESSION['error'] = "Username and password are required.";
    header("Location: ../index.php");
    exit;
}

$username_esc = mysqli_real_escape_string($conn, $username);
$sql = "SELECT * FROM users WHERE username = '$username_esc' LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($result && $row = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $row['password_hash'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        header("Location: ../game.php");
        exit;
    }
}

$_SESSION['error'] = "Invalid login.";
header("Location: ../index.php");
exit;
?>
