<?php
/**
 * models/ScoreModel.php
 * YOPY — Score data model
 *
 * All database writes use PDO prepared statements (NF-S4).
 * BR-05: UNIQUE constraint on session_id enforced at DB level.
 */

class ScoreModel
{
    /**
     * Persist a validated score for a session.
     * Throws PDOException on duplicate (BR-05: HTTP 409 upstream).
     *
     * @param PDO $pdo
     * @param int $sessionId
     * @param int $points        [0–10000]
     * @param int $completionTime seconds
     */
    public static function save(PDO $pdo, int $sessionId, int $points, int $completionTime): void
    {
        $stmt = $pdo->prepare('
            INSERT INTO scores (session_id, points, completion_time)
            VALUES (:sid, :pts, :ct)
        ');
        $stmt->execute([
            ':sid' => $sessionId,
            ':pts' => $points,
            ':ct'  => $completionTime,
        ]);
    }

    /**
     * Fetch a child's personal best score for a given game.
     * Returns ['points'=>int, 'completion_time'=>int] or null.
     */
    public static function personalBest(PDO $pdo, int $childId, int $gameId): ?array
    {
        $stmt = $pdo->prepare('
            SELECT s.points, s.completion_time
            FROM   scores s
            JOIN   game_sessions gs ON gs.session_id = s.session_id
            WHERE  gs.child_id = :cid
              AND  gs.game_id  = :gid
            ORDER  BY s.points DESC, s.completion_time ASC
            LIMIT  1
        ');
        $stmt->execute([':cid' => $childId, ':gid' => $gameId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Leaderboard: top N scores for a game across all children.
     * Returns array of ['nickname', 'points', 'completion_time', 'created_at'].
     */
    public static function leaderboard(PDO $pdo, int $gameId, int $limit = 10): array
    {
        $stmt = $pdo->prepare('
            SELECT   ch.nickname,
                     s.points,
                     s.completion_time,
                     s.created_at
            FROM     scores s
            JOIN     game_sessions gs ON gs.session_id = s.session_id
            JOIN     children ch      ON ch.child_id   = gs.child_id
            WHERE    gs.game_id = :gid
            ORDER BY s.points DESC, s.completion_time ASC
            LIMIT    :lim
        ');
        $stmt->bindValue(':gid', $gameId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit,  PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Last N sessions' scores for a child (for progress graph).
     */
    public static function recentHistory(PDO $pdo, int $childId, int $gameId, int $limit = 20): array
    {
        $stmt = $pdo->prepare('
            SELECT   s.points,
                     s.completion_time,
                     s.created_at,
                     gs.start_time
            FROM     scores s
            JOIN     game_sessions gs ON gs.session_id = s.session_id
            WHERE    gs.child_id = :cid
              AND    gs.game_id  = :gid
            ORDER BY s.created_at DESC
            LIMIT    :lim
        ');
        $stmt->bindValue(':cid', $childId, PDO::PARAM_INT);
        $stmt->bindValue(':gid', $gameId,  PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit,   PDO::PARAM_INT);
        $stmt->execute();
        return array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}