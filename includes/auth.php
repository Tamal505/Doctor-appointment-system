<?php
/**
 * Auth helper functions
 * Include this file AFTER config/db.php on any page that needs login checks.
 */

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_role() {
    return $_SESSION['role'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: ' . base_url('signin.php'));
        exit;
    }
}

function require_role($role) {
    require_login();
    if (current_role() !== $role) {
        header('Location: ' . base_url('dashboard.php'));
        exit;
    }
}

/**
 * Builds a path relative to the site root so links work whether
 * the current file lives in / , /patient/ or /doctor/
 */
function base_url($path = '') {
    // Detect how deep we are (patient/ or doctor/ subfolder vs root)
    $script = $_SERVER['SCRIPT_NAME'];
    $depth = (strpos($script, '/patient/') !== false || strpos($script, '/doctor/') !== false) ? '../' : '';
    return $depth . $path;
}

function redirect_to_dashboard() {
    $role = current_role();
    if ($role === 'doctor') {
        header('Location: ' . base_url('doctor/dashboard.php'));
    } elseif ($role === 'patient') {
        header('Location: ' . base_url('patient/dashboard.php'));
    } else {
        header('Location: ' . base_url('index.php'));
    }
    exit;
}

function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
