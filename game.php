
<?php
require_once __DIR__ . '/php/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Play – Santa's Fifteen Puzzle</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="snow-bg">
<header class="top-nav">
    <h1>Santa's Workshop – Fifteen Puzzle</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Progress</a>
        <a href="about.php">About</a>
        <a class="danger" href="logout.php">Logout</a>
    </nav>
</header>

<main class="container game-layout">
    <section class="card">
        <h2>Game Board</h2>
        <div id="game-status">
            <span>Time: <strong id="time">0</strong>s</span>
            <span>Moves: <strong id="moves">0</strong></span>
            <span>Difficulty: <strong id="difficulty-label">Chill Elf</strong></span>
            <span>Magic Power-ups Left: <strong id="magic-left">3</strong></span>
        </div>

        <div id="board" class="board"></div>

        <div class="button-row">
            <button id="btn-shuffle" class="btn primary" type="button">Shuffle Gifts</button>
            <button id="btn-reset" class="btn secondary" type="button">Reset Board</button>
            <button id="btn-magic" class="btn magic" type="button">Use Holiday Magic Power-up</button>
        </div>
    </section>

    <section class="card">
        <h2>How to Play</h2>
        <ul class="hint-list">
            <li>Click a tile next to the empty crate to move it.</li>
            <li>Arrange tiles from 1 to 15 with the empty space at the bottom-right.</li>
            <li>Finish quickly and cleanly to earn special achievements and gifts.</li>
            <li>Spend limited <strong>Holiday Magic Power-ups</strong> to highlight a helpful move.</li>
            <li>Each solved puzzle helps Santa get the sleigh perfectly organized for Christmas Eve.</li>
        </ul>
        <div id="message" class="message"></div>
    </section>
</main>

<div id="win-modal" class="modal hidden">
    <div class="modal-content">
        <h2>Puzzle Complete!</h2>
        <p>You finished in <span id="final-time"></span> seconds with <span id="final-moves"></span> moves.</p>
        <p id="achievement-text"></p>
        <p>Your stats have been saved and a gift has been added to Santa’s list.</p>
        <button id="play-again" class="btn primary" type="button">Play Again</button>
        <button class="btn secondary" type="button" onclick="window.location.href='dashboard.php'">View Progress</button>
    </div>
</div>

<script>
    const SAVE_URL = "php/save_game.php";
</script>
<script src="js/game.js"></script>
</body>
</html>
