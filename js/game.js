// js/game.js – Santa's Workshop Fifteen Puzzle logic with achievements & power-ups

let gridSize = 4;
let tiles = [];
let emptyIndex;
let moves = 0;
let seconds = 0;
let timerId = null;
let magicLeft = 3;

// This represents the difficulty for the *next* puzzle.
let difficulty = "Chill Elf";

const boardEl = document.getElementById("board");
const movesEl = document.getElementById("moves");
const timeEl = document.getElementById("time");
const diffEl = document.getElementById("difficulty-label");
const magicLeftEl = document.getElementById("magic-left");
const messageEl = document.getElementById("message");
const modalEl = document.getElementById("win-modal");
const finalTimeEl = document.getElementById("final-time");
const finalMovesEl = document.getElementById("final-moves");
const achievementTextEl = document.getElementById("achievement-text");
const btnShuffle = document.getElementById("btn-shuffle");
const btnReset = document.getElementById("btn-reset");
const btnMagic = document.getElementById("btn-magic");
const btnPlayAgain = document.getElementById("play-again");

function init() {
    createSolvedBoard();
    renderBoard();
    attachEvents();
    updateStatus();
}

function createSolvedBoard() {
    tiles = [];
    for (let i = 1; i < gridSize * gridSize; i++) {
        tiles.push(i);
    }
    tiles.push(null); // empty
    emptyIndex = tiles.length - 1;
    moves = 0;
    seconds = 0;
    stopTimer();
}

// Use the current difficulty to decide how scrambled the board is
// and how many magic power-ups the player gets for THIS puzzle.
function shuffleBoard() {
    createSolvedBoard();

    let shuffleMoves = 200;

    if (difficulty === "Chill Elf") {
        shuffleMoves = 140;
        magicLeft = 3;
    } else if (difficulty === "Busy Workshop") {
        shuffleMoves = 220;
        magicLeft = 2;
    } else { // Santa Marathon
        shuffleMoves = 260;
        magicLeft = 1;
    }

    for (let i = 0; i < shuffleMoves; i++) {
        const neighbors = getMovableIndices();
        const rand = neighbors[Math.floor(Math.random() * neighbors.length)];
        swapTiles(rand, emptyIndex);
        emptyIndex = rand;
    }

    moves = 0;
    seconds = 0;
    updateStatus();
    renderBoard();
    stopTimer();  // timer will start on first move
    messageEl.textContent = `Gifts shuffled! Current difficulty: ${difficulty}.`;
}

function attachEvents() {
    if (btnShuffle) btnShuffle.addEventListener("click", shuffleBoard);
    if (btnReset) btnReset.addEventListener("click", () => {
        createSolvedBoard();
        renderBoard();
        moves = 0;
        seconds = 0;
        updateStatus();
        messageEl.textContent = "Board reset to solved state.";
    });

    if (btnMagic) btnMagic.addEventListener("click", useHolidayMagic);

    if (boardEl) {
        boardEl.addEventListener("click", (e) => {
            const tileEl = e.target.closest(".tile");
            if (!tileEl) return;
            const index = parseInt(tileEl.dataset.index, 10);
            handleTileClick(index);
        });
    }

    if (btnPlayAgain) {
        btnPlayAgain.addEventListener("click", () => {
            modalEl.classList.add("hidden");
            shuffleBoard();
        });
    }
}

function handleTileClick(index) {
    if (tiles[index] === null) return;
    if (!isNeighbor(index, emptyIndex)) {
        messageEl.textContent = "Only tiles next to the empty space can move.";
        shakeTile(index);
        return;
    }
    swapTiles(index, emptyIndex);
    emptyIndex = index;
    moves++;

    if (!timerId) startTimer(); // timer starts on first valid move

    updateStatus();
    renderBoard();
    if (isSolved()) {
        onWin();
    }
}

function getMovableIndices() {
    const res = [];
    for (let i = 0; i < tiles.length; i++) {
        if (tiles[i] !== null && isNeighbor(i, emptyIndex)) res.push(i);
    }
    return res;
}

function isNeighbor(i, j) {
    const rowI = Math.floor(i / gridSize);
    const colI = i % gridSize;
    const rowJ = Math.floor(j / gridSize);
    const colJ = j % gridSize;
    const dx = Math.abs(rowI - rowJ);
    const dy = Math.abs(colI - colJ);
    return dx + dy === 1;
}

function swapTiles(a, b) {
    const temp = tiles[a];
    tiles[a] = tiles[b];
    tiles[b] = temp;
}

function renderBoard() {
    if (!boardEl) return;
    boardEl.innerHTML = "";
    boardEl.style.setProperty("--grid-size", gridSize);
    tiles.forEach((value, index) => {
        const tile = document.createElement("div");
        tile.dataset.index = index;
        tile.classList.add("tile");
        if (value === null) {
            tile.classList.add("empty");
        } else {
            tile.textContent = value;
        }
        boardEl.appendChild(tile);
    });
}

function startTimer() {
    if (timerId) return;
    timerId = setInterval(() => {
        seconds++;
        updateStatus();
    }, 1000);
}

function stopTimer() {
    if (timerId) {
        clearInterval(timerId);
        timerId = null;
    }
}

function updateStatus() {
    if (movesEl) movesEl.textContent = moves;
    if (timeEl) timeEl.textContent = seconds;
    if (diffEl) diffEl.textContent = difficulty;
    if (magicLeftEl) magicLeftEl.textContent = magicLeft;
}

function isSolved() {
    for (let i = 0; i < tiles.length - 1; i++) {
        if (tiles[i] !== i + 1) return false;
    }
    return tiles[tiles.length - 1] === null;
}

function useHolidayMagic() {
    if (magicLeft <= 0) {
        messageEl.textContent = "No Holiday Magic left! Solve this one on your own.";
        return;
    }
    const movable = getMovableIndices();
    if (movable.length === 0) return;
    magicLeft--;
    updateStatus();
    const bestIndex = movable[Math.floor(Math.random() * movable.length)];
    highlightTile(bestIndex);
    messageEl.textContent = "Holiday Magic Power-up: try moving the glowing tile!";
}

function highlightTile(index) {
    const tileEl = boardEl.querySelector(`.tile[data-index="${index}"]`);
    if (!tileEl) return;
    tileEl.classList.add("hint");
    setTimeout(() => tileEl.classList.remove("hint"), 1500);
}

function shakeTile(index) {
    const tileEl = boardEl.querySelector(`.tile[data-index="${index}"]`);
    if (!tileEl) return;
    tileEl.classList.add("shake");
    setTimeout(() => tileEl.classList.remove("shake"), 300);
}

function onWin() {
    stopTimer();
    if (finalTimeEl) finalTimeEl.textContent = seconds;
    if (finalMovesEl) finalMovesEl.textContent = moves;

    let achievement = "No special achievement this time – keep playing!";
    let gift = "";
    const magicUsed = 3 - magicLeft;

    if (seconds <= 60 && moves <= 80 && magicUsed === 0) {
        achievement = "🏅 Blitz Solver – You solved the puzzle super fast with no magic!";
        gift = "🎁 Gift Unlocked: Golden Sleigh Bell";
    } else if (magicUsed === 0) {
        achievement = "🎯 Pure Skill – You solved the puzzle with no Holiday Magic.";
        gift = "🎁 Gift Unlocked: Candy Cane Trophy";
    } else if (seconds >= 180 || moves >= 200) {
        achievement = "💪 Never Give Up – You pushed through a long, tough run!";
        gift = "🎁 Gift Unlocked: Mug of Hot Cocoa";
    }

    // Decide difficulty for the NEXT puzzle based mainly on how fast you finished
    let newDifficulty;

    if (seconds <= 60) {
        // Under 60s → hardest
        newDifficulty = "Santa Marathon";
    } else if (seconds <= 120) {
        // 60–120s → medium
        newDifficulty = "Busy Workshop";
    } else {
        // Slower than 2 minutes → easiest
        newDifficulty = "Chill Elf";
    }

    difficulty = newDifficulty;
    updateStatus(); // refresh difficulty label

    if (achievementTextEl) {
        achievementTextEl.textContent =
            `${achievement} ${gift} Next run difficulty: ${difficulty}.`;
    }

    console.log("New difficulty based on result:", difficulty);


    if (modalEl) modalEl.classList.remove("hidden");
    messageEl.textContent = "Great job! Puzzle solved.";

    saveGame(achievement, gift);
}

function saveGame(achievement, gift) {
    if (typeof SAVE_URL === "undefined") return;
    const magicUsed = 3 - magicLeft;

    fetch(SAVE_URL, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            moves: moves,
            time: seconds,
            difficulty: difficulty,
            gridSize: gridSize,
            magicHints: magicUsed,
            achievement: achievement,
            gift: gift
        })
    }).catch(() => {
        console.log("Failed to save game stats.");
    });
}

document.addEventListener("DOMContentLoaded", () => {
    if (!boardEl) return;
    init();
    shuffleBoard(); // start first puzzle at Chill Elf
});
