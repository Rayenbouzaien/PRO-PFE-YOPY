<?php

namespace Controllers;

use Models\UserModel;

class AuthController
{
    private static function getBasePath()
    {
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        return $basePath === '/' ? '' : $basePath;
    }

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $basePath = self::getBasePath();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token'], $_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $_SESSION['login_error'] = 'Invalid session token. Please try again.';
                header('Location: ' . $basePath . '/auth/login');
                exit;
            }

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = UserModel::findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $user['username'];
                header('Location: ' . $basePath . '/views/auth/modeChose.php');
                exit;
            } else {
                $_SESSION['login_error'] = 'Invalid email or password.';
                $_SESSION['old_email'] = $email;
                header('Location: ' . $basePath . '/auth/login');
                exit;
            }
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    public function register()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $basePath = self::getBasePath();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token'], $_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $_SESSION['register_error'] = 'Invalid session token. Please try again.';
                header('Location: ' . $basePath . '/auth/register');
                exit;
            }

            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if ($password !== $confirmPassword) {
                $_SESSION['register_error'] = 'Passwords do not match.';
                $_SESSION['register_old'] = $_POST;
                header('Location: ' . $basePath . '/auth/register');
                exit;
            }

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $user = UserModel::create([
                'username' => $username,
                'email' => $email,
                'password_hash' => $hashedPassword,
                'role' => 'parent', // Default role
            ]);

            if ($user) {
                $_SESSION['register_success'] = 'Account created successfully. Please log in.';
                header('Location: ' . $basePath . '/auth/login');
                exit;
            } else {
                $_SESSION['register_error'] = 'Failed to create account. Please try again.';
                $_SESSION['register_old'] = $_POST;
                header('Location: ' . $basePath . '/auth/register');
                exit;
            }
        }

        include __DIR__ . '/../views/auth/register.php';
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $basePath = self::getBasePath();
        session_destroy();
        header('Location: ' . $basePath . '/auth/login');
        exit;
    }
}

?>