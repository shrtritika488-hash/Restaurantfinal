<?php
// includes/functions.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security: Escape output to prevent XSS
function escape($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Redirect helper
function redirect($url)
{
    header("Location: $url");
    exit();
}

// CSRF Protection
function generate_csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function check_csrf_token($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Authentication Check
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

// Role Check Functions
function is_super_admin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'super_admin';
}

function is_admin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Check if user is admin OR super_admin
function is_admin_or_super()
{
    return is_admin() || is_super_admin();
}

function require_login()
{
    if (!is_logged_in()) {
        redirect('../login.php');
    }
}

function require_admin()
{
    if (!is_admin_or_super()) {
        redirect('../index.php'); // Or access denied page
    }
}

function require_super_admin()
{
    if (!is_super_admin()) {
        redirect('../index.php'); // Only super admins allowed
    }
}