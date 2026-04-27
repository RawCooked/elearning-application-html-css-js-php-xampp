<?php
// =========================================================
//  Database & application configuration
// =========================================================
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'elearning');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Public base URL of the app (XAMPP default).
// Adjust if you place the project in a different sub-folder.
define('BASE_URL', '/elearning/public');

define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');

// =========================================================
//  Gemini AI (used by the in-video chat assistant)
//  Get a key at https://aistudio.google.com/apikey
//  If the key is left as the placeholder, the chat falls
//  back to a friendly "demo mode" message.
// =========================================================
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY');
define('GEMINI_MODEL',   'gemini-3-flash-preview');
