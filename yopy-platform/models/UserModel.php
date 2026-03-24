<?php

namespace Models;

use mysqli;

class UserModel
{
    private static function getDbConnection()
    {
        $config = include __DIR__ . '/../config/database.php';
        return new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database'],
            $config['port']
        );
    }

    public static function findByEmail($email)
    {
        $conn = self::getDbConnection();
        $stmt = $conn->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $user;
    }

    public static function create($data)
    {
        $conn = self::getDbConnection();
        $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $data['username'], $data['email'], $data['password_hash'], $data['role']);
        $success = $stmt->execute();
        $stmt->close();
        $conn->close();
        return $success;
    }

    public static function updatePasswordByEmail($email, $passwordHash)
    {
        $conn = self::getDbConnection();
        $stmt = $conn->prepare('UPDATE users SET password_hash = ? WHERE email = ?');
        $stmt->bind_param('ss', $passwordHash, $email);
        $success = $stmt->execute();
        $stmt->close();
        $conn->close();
        return $success;
    }
}

?>