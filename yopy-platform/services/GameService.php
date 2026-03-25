<<<<<<< Updated upstream
<<<<<<< Updated upstream
=======
=======
>>>>>>> Stashed changes
<?php
/**
 * services/GameService.php
 * Shared game session management — used by all 17 YOPY games.
 *
 * SRS: REQ-13, REQ-14, REQ-18 | BR-07, BR-08
 * ARCH-03: Repository pattern — all SQL lives here, never in controllers.
 */
class GameService
{
    /**
     * Resolve a game's numeric ID from its slug name.
     * Returns null if the game doesn't exist or is inactive (REQ-39).
     */
    public static function getIdBySlug(PDO $pdo, string $slug): ?int
    {
<<<<<<< Updated upstream
        // Try schema with is_active
        try {
            $sql = "SELECT game_id FROM games WHERE slug = :slug AND is_active = 1 LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':slug' => $slug]);
            $id = $stmt->fetchColumn();
            if ($id !== false) {
                return (int)$id;
            }
        } catch (PDOException $e) {
            // Fallback for schemas without is_active
            if (($e->errorInfo[1] ?? null) !== 1054) {
                throw $e; // rethrow unexpected SQL errors
            }
        }

        // Fallback query (no is_active column)
        $sql = "SELECT game_id FROM games WHERE slug = :slug LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        $id = $stmt->fetchColumn();

        return $id !== false ? (int)$id : null;
=======
        $stmt = $pdo->prepare(
            'SELECT game_id FROM games WHERE name = :slug AND is_active = 1 LIMIT 1'
        );
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (int) $row['game_id'] : null;
>>>>>>> Stashed changes
    }

    /**
     * Create a new game_session row.
     * Difficulty is locked here and stored server-side (BR-08).
     * Returns the new session_id or null on failure.
     */
    public static function createSession(
        PDO    $pdo,
        int    $childId,
        int    $gameId,
        string $difficulty = 'easy'
    ): ?int {
        $allowed = ['easy', 'medium', 'hard'];
        if (!in_array($difficulty, $allowed, true)) {
            $difficulty = 'easy';
        }

        $stmt = $pdo->prepare(
            'INSERT INTO game_sessions (child_id, game_id, difficulty, start_time)
             VALUES (:child_id, :game_id, :difficulty, NOW())'
        );
        $stmt->execute([
            ':child_id'   => $childId,
            ':game_id'    => $gameId,
            ':difficulty' => $difficulty,
        ]);

        $id = (int) $pdo->lastInsertId();
        return $id > 0 ? $id : null;
    }

    /**
     * Mark a session as finished and record end_time.
     * Called by the score handler after a successful save.
     */
    public static function closeSession(PDO $pdo, int $sessionId): void
    {
        $stmt = $pdo->prepare(
            'UPDATE game_sessions SET end_time = NOW() WHERE session_id = :sid'
        );
        $stmt->execute([':sid' => $sessionId]);
    }

    /**
     * Verify that a game_session belongs to the given child (BR-02).
     * Returns false → caller should respond HTTP 403.
     */
    public static function sessionBelongsToChild(
        PDO $pdo,
        int $sessionId,
        int $childId
    ): bool {
        $stmt = $pdo->prepare(
            'SELECT 1 FROM game_sessions
             WHERE session_id = :sid AND child_id = :cid LIMIT 1'
        );
        $stmt->execute([':sid' => $sessionId, ':cid' => $childId]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Return the locked difficulty for an existing session (BR-08).
     * Use this to ignore any difficulty value sent by the client.
     */
    public static function getSessionDifficulty(PDO $pdo, int $sessionId): string
    {
        $stmt = $pdo->prepare(
            'SELECT difficulty FROM game_sessions WHERE session_id = :sid LIMIT 1'
        );
        $stmt->execute([':sid' => $sessionId]);
        return $stmt->fetchColumn() ?: 'easy';
    }
<<<<<<< Updated upstream

    public static function childExists(PDO $pdo, int $childId): bool
    {
        $stmt = $pdo->prepare('SELECT 1 FROM children WHERE child_id = :cid LIMIT 1');
        $stmt->execute([':cid' => $childId]);
        return (bool)$stmt->fetchColumn();
    }

    private static function columnExists(PDO $pdo, string $table, string $column): bool
    {
        $stmt = $pdo->prepare("
            SELECT 1
            FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = :tbl
              AND COLUMN_NAME = :col
            LIMIT 1
        ");
        $stmt->execute([':tbl' => $table, ':col' => $column]);
        return (bool)$stmt->fetchColumn();
    }

    public static function findChildIdByUserId(PDO $pdo, int $userId): ?int
    {
        // Schema mapping: users.id -> parents.user_id -> children.parent_id -> children.child_id
        $stmt = $pdo->prepare(
            'SELECT c.child_id
             FROM parents p
             INNER JOIN children c ON c.parent_id = p.parent_id
             WHERE p.user_id = :uid
             ORDER BY c.child_id ASC
             LIMIT 1'
        );
        $stmt->execute([':uid' => $userId]);

        $id = $stmt->fetchColumn();
        return $id !== false ? (int)$id : null;
    }
}
>>>>>>> Stashed changes
=======
}
>>>>>>> Stashed changes
