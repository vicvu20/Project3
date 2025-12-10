
<?php
require_once __DIR__ . '/php/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$sql = "SELECT * FROM game_sessions WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 20";
$result = mysqli_query($conn, $sql);
$sessions = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $sessions[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Progress – Santa's Fifteen Puzzle</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="snow-bg">
<header class="top-nav">
    <h1>Santa's Progress Log</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="game.php">Play</a>
        <a href="about.php">About</a>
        <a class="danger" href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">
    <section class="card">
        <h2>Recent Games</h2>
        <p style="margin-bottom:0.5rem;color:#d1d5e0;font-size:0.9rem;">
            Each completed run logs another chapter in Santa’s preparation story – your achievements unlock
            special gifts on his nice list.
        </p>
        <?php if (empty($sessions)): ?>
            <p>No games recorded yet. Play your first puzzle!</p>
        <?php else: ?>
            <table class="stats-table">
                <thead>
                <tr>
                    <th>Date</th>
                    <th>Grid</th>
                    <th>Difficulty</th>
                    <th>Time (s)</th>
                    <th>Moves</th>
                    <th>Magic Hints</th>
                    <th>Achievement</th>
                    <th>Gift</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($sessions as $s): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['created_at']); ?></td>
                        <td><?php echo (int)$s['grid_size']; ?>×<?php echo (int)$s['grid_size']; ?></td>
                        <td><?php echo htmlspecialchars($s['difficulty_level']); ?></td>
                        <td><?php echo (int)$s['time_seconds']; ?></td>
                        <td><?php echo (int)$s['moves']; ?></td>
                        <td><?php echo (int)$s['used_magic_hints']; ?></td>
                        <td><?php echo htmlspecialchars($s['achievement_badge'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($s['gift_name'] ?? ''); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>

<footer class="footer">
    <small>Keep playing to unlock more of Santa’s holiday rewards!</small>
</footer>
</body>
</html>
