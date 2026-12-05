<?php
/**
 * Authentication middleware
 * Protects pages by requiring a valid session and optional role check
 */

session_start();
require_once __DIR__ . '/../config.php';

/**
 * Require user to be logged in. Redirects to login if not.
 */
function require_login() {
    if (!isset($_SESSION['user_id']) && !isset($_SESSION['site_id'])) {
        header("Location: ../index.php");
        exit;
    }
}

/**
 * Require specific role. Redirects if role doesn't match.
 * @param string $required_role 'admin', 'worker', or 'client'
 */
function require_role($required_role) {
    require_login();
    if ($_SESSION['role'] !== $required_role) {
        header("Location: ../index.php");
        exit;
    }
}

/**
 * Get current user role
 */
function current_role() {
    return $_SESSION['role'] ?? 'guest';
}

/**
 * Get current user id
 */
function current_user_id() {
    return $_SESSION['user_id'] ?? $_SESSION['site_id'] ?? 0;
}

/**
 * Get current user name
 */
function current_user_name() {
    return $_SESSION['name'] ?? $_SESSION['site_name'] ?? 'User';
}

/**
 * CSRF token generation
 */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

function verify_csrf($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        die("Invalid CSRF token.");
    }
}