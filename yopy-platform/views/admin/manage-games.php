<?php
/**
 * admin/game-management.php
 * Full Game Management (Add • Delete • Lock/Unlock)
 * Uses Database::connect() – no changes needed elsewhere
 */
require_once dirname(__DIR__, 2) . '/config/database.php';
$pdo = Database::connect();

// ====================== POST HANDLERS ======================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_game']) && !empty($_POST['name'])) {
        $stmt = $pdo->prepare("INSERT INTO games 
            (name, category, difficulty, description, path, is_locked) 
            VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->execute([
            $_POST['name'],
            $_POST['category'] ?? 'General',
            $_POST['difficulty'] ?? 'Medium',
            $_POST['description'] ?? '',
            $_POST['path']
        ]);
        $success = "✅ Game added successfully!";
    }

    if (isset($_POST['delete_game']) && !empty($_POST['game_id'])) {
        $stmt = $pdo->prepare("DELETE FROM games WHERE game_id = ?");
        $stmt->execute([$_POST['game_id']]);
        $success = "🗑️ Game deleted!";
    }

    if (isset($_POST['toggle_lock']) && !empty($_POST['game_id'])) {
        $stmt = $pdo->prepare("UPDATE games SET is_locked = NOT is_locked WHERE game_id = ?");
        $stmt->execute([$_POST['game_id']]);
        $success = "🔄 Lock status updated!";
    }
}

// ====================== FETCH GAMES ======================
$stmt = $pdo->query("SELECT * FROM games ORDER BY name ASC");
$games = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-page" style="padding: 30px;">
  <h1 style="color: var(--rune-glow); font-family: var(--font-display); letter-spacing: 0.1em;">
    🕹️ Game Vault Management
  </h1>

  <?php if (isset($success)): ?>
    <div style="background:rgba(184,122,68,0.2); color:#ebc28e; padding:14px; border-radius:10px; margin:20px 0;">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <!-- ADD NEW GAME -->
  <div style="background:rgba(20,12,8,0.7); padding:24px; border-radius:12px; border:1px solid var(--glass-border); margin-bottom:40px;">
    <h2 style="margin:0 0 20px 0; color:#ebc28e;">➕ Add New Game</h2>
    <form method="POST">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div>
          <label style="display:block; margin-bottom:6px; font-size:0.8rem; color:var(--brown-light);">Game Name</label>
          <input type="text" name="name" required style="width:100%; padding:10px; background:rgba(10,5,2,0.9); border:1px solid var(--glass-border); border-radius:8px; color:#ebc28e;">
        </div>
        <div>
          <label style="display:block; margin-bottom:6px; font-size:0.8rem; color:var(--brown-light);">Category</label>
          <input type="text" name="category" placeholder="Memory / Logic / Reaction ..." value="General" style="width:100%; padding:10px; background:rgba(10,5,2,0.9); border:1px solid var(--glass-border); border-radius:8px; color:#ebc28e;">
        </div>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:16px;">
        <div>
          <label style="display:block; margin-bottom:6px; font-size:0.8rem; color:var(--brown-light);">Difficulty</label>
          <select name="difficulty" style="width:100%; padding:10px; background:rgba(10,5,2,0.9); border:1px solid var(--glass-border); border-radius:8px; color:#ebc28e;">
            <option value="Easy">Easy</option>
            <option value="Medium" selected>Medium</option>
            <option value="Hard">Hard</option>
          </select>
        </div>
        <div>
          <label style="display:block; margin-bottom:6px; font-size:0.8rem; color:var(--brown-light);">Launch Path</label>
          <input type="text" name="path" required placeholder="../games/..." style="width:100%; padding:10px; background:rgba(10,5,2,0.9); border:1px solid var(--glass-border); border-radius:8px; color:#ebc28e;">
        </div>
      </div>

      <div style="margin-top:16px;">
        <label style="display:block; margin-bottom:6px; font-size:0.8rem; color:var(--brown-light);">Description</label>
        <textarea name="description" rows="3" style="width:100%; padding:10px; background:rgba(10,5,2,0.9); border:1px solid var(--glass-border); border-radius:8px; color:#ebc28e;"></textarea>
      </div>

      <button type="submit" name="add_game" style="margin-top:20px; background:var(--rune-glow); color:#111; font-weight:700; padding:12px 28px; border:none; border-radius:10px; cursor:pointer;">
        Add Game to Vault
      </button>
    </form>
  </div>

  <!-- GAMES TABLE -->
  <h2 style="margin-bottom:15px;">All Games (<?= count($games) ?>)</h2>
  <table style="width:100%; border-collapse:collapse; background:rgba(20,12,8,0.6); border:1px solid var(--glass-border); border-radius:12px; overflow:hidden;">
    <thead>
      <tr style="background:rgba(58,36,24,0.9);">
        <th style="padding:14px; text-align:left; color:var(--brown-light); font-size:0.75rem; text-transform:uppercase;">Name</th>
        <th style="padding:14px; text-align:left; color:var(--brown-light); font-size:0.75rem; text-transform:uppercase;">Category</th>
        <th style="padding:14px; text-align:left; color:var(--brown-light); font-size:0.75rem; text-transform:uppercase;">Difficulty</th>
        <th style="padding:14px; text-align:left; color:var(--brown-light); font-size:0.75rem; text-transform:uppercase;">Path</th>
        <th style="padding:14px; text-align:center; color:var(--brown-light); font-size:0.75rem; text-transform:uppercase;">Status</th>
        <th style="padding:14px; text-align:center; color:var(--brown-light); font-size:0.75rem; text-transform:uppercase;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($games as $g): ?>
      <tr style="border-bottom:1px solid var(--glass-border);">
        <td style="padding:14px;"><?= htmlspecialchars($g['name']) ?></td>
        <td style="padding:14px;"><?= htmlspecialchars($g['category']) ?></td>
        <td style="padding:14px;"><?= htmlspecialchars($g['difficulty']) ?></td>
        <td style="padding:14px; font-family:monospace; font-size:0.85rem;"><?= htmlspecialchars($g['path']) ?></td>
        <td style="padding:14px; text-align:center;">
          <?php if ($g['is_locked']): ?>
            <span style="color:#f59e0b; font-weight:bold;">🔒 LOCKED</span>
          <?php else: ?>
            <span style="color:#4ade80;">✅ Active</span>
          <?php endif; ?>
        </td>
        <td style="padding:14px; text-align:center;">
          <form method="POST" style="display:inline;">
            <input type="hidden" name="game_id" value="<?= $g['game_id'] ?>">
            <button type="submit" name="toggle_lock" 
                    style="background:#b5783a; color:white; border:none; padding:6px 14px; border-radius:8px; cursor:pointer;"
                    onclick="return confirm('Toggle lock for this game?')">
              <?= $g['is_locked'] ? '🔓 Unlock' : '🔒 Lock' ?>
            </button>
          </form>
          <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this game FOREVER?')">
            <input type="hidden" name="game_id" value="<?= $g['game_id'] ?>">
            <button type="submit" name="delete_game" 
                    style="background:#9f2a2a; color:white; border:none; padding:6px 14px; border-radius:8px; cursor:pointer;">
              🗑️ Delete
            </button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p style="margin-top:30px; font-size:0.8rem; color:var(--brown-dark);">
    📌 Games with <strong>is_locked = 1</strong> will show with chains in the games-grid (once you make the grid dynamic).
    Add / delete / lock works instantly.
  </p>
</div>