class MiniSudoku {
    constructor() {
        this.grid = [
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0]
        ];
        this.solution = [
            [1, 2, 3, 4],
            [3, 4, 1, 2],
            [2, 3, 4, 1],
            [4, 1, 2, 3]
        ];
        this.selectedCell = null;
        this.gridElement = document.getElementById('sudokuGrid');

        this.init();
    }

    init() {
        this.renderGrid();
        this.setupNumPad();
        document.getElementById('checkBtn').addEventListener('click', () => this.validate());
    }

    renderGrid() {
        this.gridElement.innerHTML = '';
        for (let r = 0; r < 4; r++) {
            for (let c = 0; c < 4; c++) {
                const cell = document.createElement('div');
                cell.className = 'cell';
                
                // Pre-fill some numbers for the puzzle
                if ((r + c) % 3 === 0) {
                    this.grid[r][c] = this.solution[r][c];
                    cell.textContent = this.grid[r][c];
                    cell.classList.add('fixed');
                } else {
                    cell.addEventListener('click', () => this.selectCell(cell, r, c));
                }

                cell.dataset.row = r;
                cell.dataset.col = c;
                this.gridElement.appendChild(cell);
            }
        }
    }

    selectCell(element, r, c) {
        if (this.selectedCell) this.selectedCell.el.classList.remove('selected');
        this.selectedCell = { el: element, r: r, c: c };
        element.classList.add('selected');
    }

    setupNumPad() {
        document.querySelectorAll('.num-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                if (!this.selectedCell) return;
                const val = parseInt(btn.dataset.val);
                this.grid[this.selectedCell.r][this.selectedCell.c] = val;
                this.selectedCell.el.textContent = val === 0 ? '' : val;
            });
        });
    }

    validate() {
        let isCorrect = true;
        for (let r = 0; r < 4; r++) {
            for (let c = 0; c < 4; c++) {
                if (this.grid[r][c] !== this.solution[r][c]) {
                    isCorrect = false;
                    break;
                }
            }
        }

        if (isCorrect) {
            alert("System Stabilized! Well done.");
            // Here we would call BehaviorCollector.record('completion_rate', 1)
        } else {
            gsap.to("#sudokuGrid", { x: 10, duration: 0.1, repeat: 5, yoyo: true });
            alert("Sequence error. Check your rows and columns!");
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new MiniSudoku();
});