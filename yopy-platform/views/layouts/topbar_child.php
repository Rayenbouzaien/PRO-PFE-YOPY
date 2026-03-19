<style>
    .yopy-topbar {
        background: rgba(255, 255, 255, 0.05); /* Ultra-light transparency */
        backdrop-filter: blur(15px); /* The "Glass" effect */
        -webkit-backdrop-filter: blur(15px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 10px 30px;
        position: sticky;
        top: 0;
        z-index: 1000;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    }

    .brand-logo {
        font-weight: 800;
        font-size: 1.5rem;
        background: linear-gradient(45deg, #ff007a, #7a00ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-decoration: none;
        letter-spacing: 1px;
    }

    .user-pill {
        background: rgba(255, 255, 255, 0.1);
        padding: 5px 15px;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .core-memory-orb {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: #ffd700; /* Joy color */
        box-shadow: 0 0 10px #ffd700;
        display: inline-block;
    }

    .back-btn {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        font-size: 0.9rem;
        transition: 0.3s;
    }

    .back-btn:hover {
        color: #fff;
    }
</style>

<nav class="yopy-topbar">
    <div class="d-flex align-items-center gap-4">
        <a href="../game-menu/menu.php" class="brand-logo">YOPY</a>
        <a href="../game-menu/menu.php" class="back-btn">← Quit Game</a>
    </div>

 <div class="user-pill">
    <span class="core-memory-orb"></span>
    <span class="fw-bold">
        <?php echo htmlspecialchars($nickname ?? 'Guest Explorer'); ?>
    </span>
</div>
</nav>