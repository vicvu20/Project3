
<?php
require_once __DIR__ . '/php/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Santa's Workshop – Fifteen Puzzle</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="snow-bg">
<header class="top-nav">
    <h1>Santa's Workshop – Fifteen Puzzle</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="game.php">Play</a>
        <a href="dashboard.php">Progress</a>
        <a href="about.php">About</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a class="danger" href="logout.php">Logout</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container two-column">
    <section class="card">
        <h2>Welcome</h2>
        <p>
            Help Santa's helpers slide the numbered gift crates into order before Christmas Eve.
            Track your progress, unlock festive achievements, and earn cozy holiday rewards.
        </p>
        <?php if (isset($_SESSION['user_id'])): ?>
            <p><strong>Logged in as:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <div class="button-row">
                <a class="btn primary" href="game.php">Play Puzzle</a>
                <a class="btn secondary" href="dashboard.php">View Progress</a>
                <a class="btn" href="about.php">About</a>
                <a class="btn danger" href="logout.php">Logout</a>
            </div>
        <?php else: ?>
            <p>Please log in or create an account to start playing.</p>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <p class="error-msg"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></p>
        <?php endif; ?>
    </section>

    <section class="card stack">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="form-card">
                <h2>Login</h2>
                <form method="post" action="php/login.php">
                    <label>Username
                        <input type="text" name="username" required>
                    </label>
                    <label>Password
                        <input type="password" name="password" required>
                    </label>
                    <button class="btn primary" type="submit">Login</button>
                </form>
            </div>

            <div class="form-card">
                <h2>Register</h2>
                <form method="post" action="php/register.php">
                    <label>Username
                        <input type="text" name="username" required>
                    </label>
                    <label>Email
                        <input type="email" name="email" required>
                    </label>
                    <label>Password
                        <input type="password" name="password" required>
                    </label>
                    <button class="btn secondary" type="submit">Create Account</button>
                </form>
            </div>
        <?php else: ?>
            <p>You’re already logged in. Jump into the puzzle!</p>
        <?php endif; ?>
    </section>
</main>

<footer class="footer">
    <small>&copy; 2025 Santa's Workshop Puzzle – Project 4</small>
</footer>
</body>
</html>
