<?php
/**
 * Small, dependency-free helpers used all over the project.
 */

/* ----------------------------------------------------------------- config */

/**
 * Read a config value with dot notation:  app_config('db.host'), app_config('app.debug', false)
 * Values come from config/config.local.php; environment variables override the DB settings
 * (OMARGRAM_DB_HOST, OMARGRAM_DB_PORT, OMARGRAM_DB_NAME, OMARGRAM_DB_USER, OMARGRAM_DB_PASS).
 */
function app_config($key = null, $default = null)
{
    static $config = null;

    if ($config === null) {
        $file   = dirname(__DIR__) . '/config/config.local.php';
        $config = is_file($file) ? (array) require $file : [];

        $env = [
            'host' => 'OMARGRAM_DB_HOST',
            'port' => 'OMARGRAM_DB_PORT',
            'name' => 'OMARGRAM_DB_NAME',
            'user' => 'OMARGRAM_DB_USER',
            'pass' => 'OMARGRAM_DB_PASS',
        ];
        foreach ($env as $field => $var) {
            $value = getenv($var);
            if ($value !== false && $value !== '') {
                $config['db'][$field] = $value;
            }
        }
    }

    if ($key === null) {
        return $config;
    }

    $value = $config;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/* ------------------------------------------------------------------- urls */

function is_https()
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
}

/** Web path of the project root, always with leading and trailing slash ("/" or "/omargram/"). */
function detect_base_url()
{
    $configured = (string) app_config('app.base_url', '');
    if ($configured !== '') {
        return '/' . trim($configured, '/') . ($configured === '/' ? '' : '/');
    }

    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    if ($docRoot === false) {
        return '/';
    }
    $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');
    $root    = rtrim(str_replace('\\', '/', APP_ROOT), '/');

    if ($docRoot !== '' && strpos($root, $docRoot) === 0) {
        return rtrim(substr($root, strlen($docRoot)), '/') . '/';
    }
    return '/';
}

/** url('search/') -> "/search/" (respects sub-folder installs) */
function url($path = '')
{
    return BASE_URL . ltrim((string) $path, '/');
}

/** asset('css/main.css') -> "/assets/css/main.css" */
function asset($path)
{
    return url('assets/' . ltrim($path, '/'));
}

/** Full https://host/path URL, used for the "share" button. */
function absolute_url($path = '')
{
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    return (is_https() ? 'https' : 'http') . '://' . $host . url($path);
}

/**
 * Public URL of an uploaded image. Only the file name is stored in the database.
 * Old rows that still contain "../post_images/xyz.jpg" keep working: only the basename is used.
 *
 * @param string $folder avatars | posts | stories
 */
function media_url($folder, $stored)
{
    $name = basename(str_replace('\\', '/', (string) $stored));
    if ($name === '' || $name === '.' || $name === '..') {
        return $folder === 'avatars' ? asset('img/default-avatar.svg') : '';
    }
    return url('uploads/' . $folder . '/' . rawurlencode($name));
}

/* --------------------------------------------------------------- response */

/** Escape for HTML output. ALWAYS use this for anything that comes from the database or the user. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

/** Redirect to the page the user came from (same host only), otherwise to $fallback. */
function redirect_back($fallback = '')
{
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
    $refHost = $referer !== '' ? parse_url($referer, PHP_URL_HOST) : null;
    $myHost  = isset($_SERVER['HTTP_HOST']) ? strtok($_SERVER['HTTP_HOST'], ':') : '';

    if ($refHost && strcasecmp($refHost, $myHost) === 0) {
        header('Location: ' . $referer);
        exit;
    }
    redirect($fallback);
}

function json_response(array $data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function is_post_request()
{
    return isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
}

/** Show a plain error page and stop. $detail is only shown when app.debug is on. */
function fail($message, $detail = '', $status = 500)
{
    http_response_code($status);
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Fehler</title>'
        . '<body style="font-family:sans-serif;background:#000;color:#fff;padding:2em">'
        . '<h1>' . e($message) . '</h1>';
    if ($detail !== '' && app_config('app.debug', false)) {
        echo '<pre style="white-space:pre-wrap;color:#f88">' . e($detail) . '</pre>';
    }
    echo '</body>';
    exit;
}

/* ------------------------------------------------------------------ views */

/** Render app/views/<name>.php with the given variables. */
function view($name, array $vars = [])
{
    extract($vars, EXTR_SKIP);
    require APP_ROOT . '/app/views/' . $name . '.php';
}

function format_date($value, $format = 'd.m.Y')
{
    $time = strtotime((string) $value);
    return $time ? date($format, $time) : '';
}
