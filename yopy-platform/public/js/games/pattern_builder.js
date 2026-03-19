class PatternBuilder {
    constructor() {
        this.colors = ['joy', 'sadness', 'anger', 'fear'];

        this.display = document.getElementById('sequenceDisplay');
        this.palette = document.getElementById('choicePalette');
        this.nextBtn = document.getElementById('nextBtn');
        this.gameStage = document.getElementById('gameStage');

        this.level = 1;
        this.currentPattern = [];
        this.correctAnswers = [];

        // AI Collector
        this.collector = (typeof BehaviorCollector !== 'undefined')
            ? new BehaviorCollector('pattern_builder')
            : null;

        this.lastActionTime = Date.now();

        if (!this.display || !this.palette || !this.nextBtn) {
            console.error("Missing DOM elements");
            return;
        }

        this.nextBtn.addEventListener('click', () => this.generatePattern());

        this.initPalette();
        this.generatePattern();
    }

    initPalette() {
        this.palette.innerHTML = '';

        this.colors.forEach(color => {
            const btn = document.createElement('div');
            btn.className = `orb color-${color}`;
            btn.addEventListener('click', () => this.checkAnswer(color));
            this.palette.appendChild(btn);
        });
    }

    // =========================
    // PATTERN GENERATION
    // =========================
    generatePattern() {
        if (this.collector && this.level > 1) {
            this.collector.flush();
        }

        this.display.innerHTML = '';
        this.correctAnswers = [];

        const type = this.getPatternType();

        switch (type) {
            case 'ABAB': this.buildABAB(); break;
            case 'ABCABC': this.buildABCABC(); break;
            case 'AAB': this.buildAAB(); break;
            case 'MIRROR': this.buildMirror(); break;
        }

        this.renderPattern();
        this.animateOrbs();

        this.lastActionTime = Date.now();
    }

    getPatternType() {
        const types = ['ABAB', 'ABCABC', 'AAB', 'MIRROR'];
        return types[Math.floor(Math.random() * Math.min(types.length, this.level + 1))];
    }

    getRandomColor(exclude = []) {
        let color;
        do {
            color = this.colors[Math.floor(Math.random() * this.colors.length)];
        } while (exclude.includes(color));
        return color;
    }

    // =========================
    // PATTERN TYPES (CONSISTENT)
    // =========================
    buildABAB() {
        const A = this.getRandomColor();
        const B = this.getRandomColor([A]);

        this.currentPattern = [A, B, A, '?'];
        this.correctAnswers = [B];
    }

    buildABCABC() {
        const A = this.getRandomColor();
        const B = this.getRandomColor([A]);
        const C = this.getRandomColor([A, B]);

        this.currentPattern = [A, B, C, A, B, '?'];
        this.correctAnswers = [C];
    }

    buildAAB() {
        const A = this.getRandomColor();
        const B = this.getRandomColor([A]);

        this.currentPattern = [A, A, B, A, A, '?'];
        this.correctAnswers = [B];
    }

    buildMirror() {
        const A = this.getRandomColor();
        const B = this.getRandomColor([A]);

        this.currentPattern = [A, B, B, '?'];
        this.correctAnswers = [A];
    }

    // =========================
    // RENDER
    // =========================
    renderPattern() {
        this.currentPattern.forEach((color, index) => {
            const slot = document.createElement('div');
            slot.className = 'slot';

            if (color === '?') {
                slot.classList.add('hidden-answer');
                slot.dataset.index = index;
                slot.textContent = '?';
            } else {
                const orb = document.createElement('div');
                orb.className = `orb color-${color}`;
                slot.appendChild(orb);
            }

            this.display.appendChild(slot);
        });
    }

    // =========================
    // GAME LOGIC + AI TRACKING
    // =========================
    checkAnswer(choice) {
        const hiddenSlots = document.querySelectorAll('.hidden-answer');
        if (hiddenSlots.length === 0) return;

        const expected = this.correctAnswers[0];

        // AI Tracking
        if (this.collector) {
            this.collector.record('attempts', 1);
            this.collector.record('reaction_time', Date.now() - this.lastActionTime);
        }

        if (choice === expected) {
            const slot = hiddenSlots[0];
            slot.innerHTML = '';

            const orb = document.createElement('div');
            orb.className = `orb color-${choice}`;
            slot.appendChild(orb);
            slot.classList.remove('hidden-answer');

            this.correctAnswers.shift();

            if (typeof gsap !== "undefined") {
                gsap.to(orb, { scale: 1.2, yoyo: true, repeat: 1, duration: 0.3 });
            }

            if (this.correctAnswers.length === 0) {
                this.level++;

                if (this.collector) {
                    this.collector.record('success', 1);
                }

                setTimeout(() => this.generatePattern(), 800);
            }

        } else {
            if (this.collector) {
                this.collector.record('errors', 1);
            }

            if (typeof gsap !== "undefined" && this.gameStage) {
                gsap.to(this.gameStage, {
                    x: 10,
                    duration: 0.1,
                    repeat: 5,
                    yoyo: true
                });
            }
        }

        this.lastActionTime = Date.now();
    }

    // =========================
    // ANIMATION
    // =========================
    animateOrbs() {
        if (typeof gsap !== "undefined") {
            gsap.from(".orb", {
                scale: 0,
                duration: 0.4,
                stagger: 0.05
            });
        }
    }
}

// SAFE INIT
document.addEventListener('DOMContentLoaded', () => {
    new PatternBuilder();
});