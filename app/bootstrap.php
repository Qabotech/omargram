<?php
/**
 * Omargram bootstrap - require this at the very top of every page:
 *
 *     require __DIR__ . '/app/bootstrap.php';          // from the project root
 *     require __DIR__ . '/../app/bootstrap.php';       // from a sub-folder page
 *
 * Loads config, helpers, the database layer and starts the session.
 */
if (defined('APP_ROOT')) {
    return;
}

define('APP_ROOT', dirname(__DIR__));

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Uploads.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/PostRepository.php';
require_once __DIR__ . '/repositories/StoryRepository.php';
require_once __DIR__ . '/repositories/CommentRepository.php';

if (app_config('app.debug', false)) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

define('BASE_URL', detect_base_url());

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
