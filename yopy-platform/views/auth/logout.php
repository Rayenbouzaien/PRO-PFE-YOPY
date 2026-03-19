<?php
/**
 * YOPY — Logout
 * GET /logout.php  (linked from every "Sign out" button)
 *
 * Destroys the session and bounces the user to the login page.
 * Place this file at project root, next to modeChose.php.
 */

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

$root = __DIR__;

require_once $root . '/config/app.php';
require_once $root . '/controllers/AuthController.php';

(new AuthController())->handleLogout();
