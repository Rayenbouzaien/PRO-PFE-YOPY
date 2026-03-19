class MemoryMatrix {
    constructor() {
        this.level = 1;
        this.gridSize = 3;

        this.pattern = [];
        this.userSequence = [];

        this.score = 0;

        this.isWatching = true;
        this.inputLocked = true;
        this.gameActive = false;

        this.gridElement = document.getElementById('matrixGrid');
        this.startBtn = document.getElementById('startBtn');
        this.scoreDisplay = document.getElementById('scoreDisplay');
        this.messageBox = document.getElementById('gameMessage');
        this.timerDisplay = document.getElementById('timerDisplay');

        this.timerInterval = null;
        this.timeLeft = 0;

        if (!this.gridElement || !this.startBtn) {
            console.error("Missing DOM elements");
            return;
        }

        this.startBtn.addEventListener('click', () => this.nextLevel());
    }

    // ================= GRID =================
    initGrid() {
        this.gridElement.innerHTML = '';

        this.gridSize = Math.min(3 + Math.floor(this.level / 3), 6);

        this.gridElement.style.gridTemplateColumns =
            `repeat(${this.gridSize}, 60px)`;

        for (let i = 0; i < this.gridSize * this.gridSize; i++) {
            const orb = document.createElement('div');
            orb.classList.add('orb');
            orb.dataset.index = i;

            orb.addEventListener('click', (e) => this.handleSelection(e));

            this.gridElement.appendChild(orb);
        }
    }

    // ================= LEVEL =================
    nextLevel() {
        this.clearTimer();

        this.gameActive = false;
        this.inputLocked = true;
        this.isWatching = true;

        this.initGrid();

        this.userSequence = [];
        this.pattern = [];

        this.showMessage(`Level ${this.level}`, "info");

        this.generatePattern();
        this.showPattern();
    }

    generatePattern() {
        const length = 3 + Math.floor(this.level * 0.8);

        for (let i = 0; i < length; i++) {
            this.pattern.push(
                Math.floor(Math.random() * (this.gridSize * this.gridSize))
            );
        }

        this.mode = Math.random() > 0.5 ? "NORMAL" : "REVERSE";
    }

    // ================= DISPLAY =================
    showPattern() {
        const speed = Math.max(0.6 - this.level * 0.03, 0.2);

        let tl = gsap.timeline({
            onComplete: () => {
                this.isWatching = false;
                this.inputLocked = false;
                this.startTimer();
            }
        });

        this.pattern.forEach((idx) => {
            const orb = document.querySelector(`.orb[data-index='${idx}']`);

            if (!orb) return;

            tl.to(orb, { backgroundColor: "#ffd700", duration: speed })
              .to(orb, { backgroundColor: "rgba(255,255,255,0.1)", duration: speed });
        });
    }

    // ================= TIMER =================
   startTimer() {
    this.clearTimer(); // Stop any previous timer

    // Increase time as level increases, max cap 15s
    this.timeLeft = Math.min(5 + this.level * 0.5, 15);

    this.updateTimer();
    this.gameActive = true;

    this.timerInterval = setInterval(() => {
        if (!this.gameActive) return;

        this.timeLeft -= 0.1;
        this.updateTimer();

        if (this.timeLeft <= 0) {
            this.fail("Time's up");
        }
    }, 100);
}

    updateTimer() {
        if (!this.timerDisplay) return;

        this.timerDisplay.innerText = this.timeLeft.toFixed(1) + "s";

        if (this.timeLeft < 2) {
            this.timerDisplay.classList.add('low');
        } else {
            this.timerDisplay.classList.remove('low');
        }
    }

    clearTimer() {
        if (this.timerInterval) {
            clearInterval(this.timerInterval);
            this.timerInterval = null;
        }
    }

    // ================= INPUT =================
    handleSelection(e) {
        if (!this.gameActive || this.isWatching || this.inputLocked) return;

        const index = parseInt(e.target.dataset.index);

        this.userSequence.push(index);

        gsap.to(e.target, {
            scale: 1.2,
            duration: 0.1,
            yoyo: true,
            repeat: 1
        });

        const expected = (this.mode === "REVERSE")
            ? [...this.pattern].reverse()
            : this.pattern;

        const step = this.userSequence.length - 1;

        if (index !== expected[step]) {
            this.fail("Wrong sequence");
            return;
        }

        if (this.userSequence.length === this.pattern.length) {
            this.success();
        }
    }

    // ================= RESULTS =================
    success() {
        if (!this.gameActive) return;

        this.gameActive = false;
        this.inputLocked = true;

        this.clearTimer();

        this.score += 100 + this.level * 20;
        this.scoreDisplay.innerText = this.score;

        this.showMessage("Correct! Next level...", "success");

        this.level++;

        setTimeout(() => this.nextLevel(), 1000);
    }

    fail(reason) {
        if (!this.gameActive) return;

        this.gameActive = false;
        this.inputLocked = true;

        this.clearTimer();

        this.showMessage(`Failed: ${reason}`, "error");

        if (typeof gsap !== "undefined") {
            gsap.to(this.gridElement, {
                x: 10,
                duration: 0.1,
                repeat: 5,
                yoyo: true
            });
        }

        this.level = Math.max(1, this.level - 1);

        setTimeout(() => this.nextLevel(), 1200);
    }

    // ================= MESSAGE =================
    showMessage(text, type) {
        if (!this.messageBox) return;

        this.messageBox.innerText = text;
        this.messageBox.className = `message ${type}`;

        setTimeout(() => {
            this.messageBox.innerText = '';
        }, 1500);
    }
}

// INIT
document.addEventListener('DOMContentLoaded', () => {
    new MemoryMatrix();
});