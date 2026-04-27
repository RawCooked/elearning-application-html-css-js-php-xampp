<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    public function showLogin(): void {
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void {
        $mode = $_POST['mode'] ?? 'client';

        if ($mode === 'admin') {
            $admin = User::findByName('admin');
            if (!$admin) {
                $id = User::create('admin', 'admin');
                $admin = ['id' => $id, 'name' => 'admin', 'role' => 'admin'];
            }
            $_SESSION['user_id'] = (int) $admin['id'];
            $_SESSION['role']    = 'admin';
            $_SESSION['name']    = 'admin';
            header('Location: ' . BASE_URL . '/index.php?route=admin');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        if ($name === '' || $name === 'admin') {
            $_SESSION['flash'] = 'Please enter a valid name (cannot be "admin").';
            header('Location: ' . BASE_URL . '/login.index.php');
            exit;
        }
        $user = User::findOrCreateClient($name);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role']    = 'client';
        $_SESSION['name']    = $user['name'];
        header('Location: ' . BASE_URL . '/index.php?route=home');
        exit;
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . BASE_URL . '/login.index.php');
        exit;
    }
}
