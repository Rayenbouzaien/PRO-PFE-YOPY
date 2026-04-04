<?php
/**
 * debug_behavior.php
 * DROP THIS FILE at: games/memory_game/debug_behavior.php
 * Open in browser while logged in as a child, AFTER playing a game.
 * DELETE THIS FILE before going to production.
 */
session_start();
header('Content-Type: text/plain; charset=utf-8');

echo "═══════════════════════════════════════\n";
echo " YOPY — Behavior Debug Probe\n";
echo "═══════════════════════════════════════\n\n";

// ── 1. Session dump ──────────────────────────────────────────
echo "── SESSION ──────────────────────────────\n";
foreach ($_SESSION as $k => $v) {
    echo "  \$_SESSION['{$k}'] = " . json_encode($v) . "\n";
}
echo "\n";

// ── 2. DB connection ─────────────────────────────────────────
echo "── DATABASE ─────────────────────────────\n";
try {
    require_once '../../../../config/database.php';
    $pdo = Database::connect();
    echo "  Connection: OK\n\n";

    // Latest game sessions
    echo "  Latest game_sessions:\n";
    $rows = $pdo->query("
        SELECT gs.session_id, gs.child_id, gs.game_id, g.name,
               gs.start_time, gs.end_time
        FROM   game_sessions gs
        JOIN   games g USING (game_id)
        ORDER  BY gs.session_id DESC
        LIMIT  5
    ")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        echo "    session_id={$r['session_id']}  child_id={$r['child_id']}  "
           . "game='{$r['name']}'  end=" . ($r['end_time'] ?? 'NULL') . "\n";
    }

    // Latest behavior_signals
    echo "\n  Latest behavior_signals:\n";
    $rows = $pdo->query("SELECT * FROM behavior_signals ORDER BY signal_id DESC LIMIT 3")
                ->fetchAll(PDO::FETCH_ASSOC);
    if ($rows) {
        foreach ($rows as $r) {
            echo "    signal_id={$r['signal_id']}  session_id={$r['session_id']}"
               . "  error_rate={$r['error_rate']}  captured_at={$r['captured_at']}\n";
        }
    } else {
        echo "    (none — behavior_signals is empty)\n";
    }

    // Latest emotional_states
    echo "\n  Latest emotional_states:\n";
    $rows = $pdo->query("SELECT * FROM emotional_states ORDER BY state_id DESC LIMIT 3")
                ->fetchAll(PDO::FETCH_ASSOC);
    if ($rows) {
        foreach ($rows as $r) {
            echo "    state_id={$r['state_id']}  session_id={$r['session_id']}"
               . "  state={$r['dominant_state']}  conf={$r['confidence']}\n";
        }
    } else {
        echo "    (none — emotional_states is empty)\n";
    }

    // Games table — what name is registered?
    echo "\n  Games table:\n";
    $rows = $pdo->query("SELECT game_id, name, path FROM games ORDER BY game_id")
                ->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        echo "    game_id={$r['game_id']}  name='{$r['name']}'  path={$r['path']}\n";
    }

} catch (Exception $e) {
    echo "  Connection FAILED: " . $e->getMessage() . "\n";
}

echo "\n── EXPECTED FLUSH PAYLOAD (simulate) ───\n";
echo "  JS gameId string sent: 'memory_game'\n";
echo "  fetch URL resolved:    games/api/behavior  (from games/memory_game/)\n";
echo "  Your behavior.php is:  games/memory_game/behavior.php  ← fix the URL\n";
echo "\nDone. Delete this file before production.\n";
