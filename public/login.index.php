<?php
session_start();
require_once __DIR__ . '/../config/config.php';

// If already logged in, send the user to their proper area.
if (!empty($_SESSION['user_id'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header('Location: ' . BASE_URL . '/index.php?route=admin');
    } else {
        header('Location: ' . BASE_URL . '/index.php?route=home');
    }
    exit;
}

require_once __DIR__ . '/../app/controllers/AuthController.php';
(new AuthController())->showLogin();
