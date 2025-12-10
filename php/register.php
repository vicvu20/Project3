
<?php
require_once __DIR__ . '/db.php';

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email    = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $email === '' || $password === '') {
    $_SESSION['error'] = "All fields are required for registration.";
    header("Location: ../index.php");
    exit;
}

$username_esc = mysqli_real_escape_string($conn, $username);
$email_esc    = mysqli_real_escape_string($conn, $email);
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password_hash)
        VALUES ('$username_esc', '$email_esc', '$password_hash')";

if (mysqli_query($conn, $sql)) {
    $_SESSION['user_id'] = mysqli_insert_id($conn);
    $_SESSION['username'] = $username;
    header("Location: ../game.php");
    exit;
} else {
    $_SESSION['error'] = "Registration failed. Username or email may already exist.";
    header("Location: ../index.php");
    exit;
}
?>
