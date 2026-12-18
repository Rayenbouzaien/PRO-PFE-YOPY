<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit(1);
}
require_once __DIR__ . '/../../config/database.php';

$password = (string) getenv('YOPY_SQLI_TEST_PASSWORD');
$idsFile = (string) getenv('YOPY_SQLI_IDS_FILE');
if (strlen($password) < 24 || $idsFile === '') {
    fwrite(STDERR, "Missing ephemeral SQLi test configuration.\n");
    exit(1);
}

try {
    $pdo = Database::connect();
    $pdo->beginTransaction();
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    if ($passwordHash === false) {
        throw new RuntimeException('Password hashing failed.');
    }

    $insertUser = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, role, plan, status)
         VALUES (:username, :email, :password_hash, :role, :plan, :status)'
    );
    $insertParent = $pdo->prepare('INSERT INTO parents (user_id) VALUES (:user_id)');
    $insertChild = $pdo->prepare(
        'INSERT INTO children (parent_id, nickname, age, emoji, theme)
         VALUES (:parent_id, :nickname, :age, :emoji, :theme)'
    );

    $accounts = [
        ['username' => 'sqli-parent-a', 'email' => 'sqli-parent-a@example.test', 'child' => 'Parent A Child'],
        ['username' => 'sqli-parent-b', 'email' => 'sqli-parent-b@example.test', 'child' => 'Parent B Child'],
    ];
    $ids = [];

    foreach ($accounts as $account) {
        $insertUser->execute([
            ':username' => $account['username'],
            ':email' => $account['email'],
            ':password_hash' => $passwordHash,
            ':role' => 'parent',
            ':plan' => 'free',
            ':status' => 'active',
        ]);
        $userId = (int) $pdo->lastInsertId();
        $insertParent->execute([':user_id' => $userId]);
        $parentId = (int) $pdo->lastInsertId();
        $insertChild->execute([
            ':parent_id' => $parentId,
            ':nickname' => $account['child'],
            ':age' => 9,
            ':emoji' => '🦊',
            ':theme' => 'theme-rose',
        ]);
        $ids[] = [
            'email' => $account['email'],
            'child_id' => (int) $pdo->lastInsertId(),
            'child_name' => $account['child'],
        ];
    }

    $pdo->commit();
    file_put_contents($idsFile, json_encode($ids, JSON_THROW_ON_ERROR));
    fwrite(STDOUT, "Seeded two disposable parent accounts and isolated child records.\n");
} catch (Throwable $error) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Unable to seed SQL injection test data. Check the disposable database schema.\n");
    exit(1);
}
