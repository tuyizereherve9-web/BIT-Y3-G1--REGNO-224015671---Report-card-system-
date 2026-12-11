<?php
// Small helper functions used by controllers and views.

const TERMS = ['Term 1', 'Term 2', 'Term 3'];

// Escape output to prevent XSS
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function base_url() {
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    return rtrim($dir, '/');
}

// Build a link to a route, e.g. url('students/edit', ['id' => 3])
function url($route = '', $params = []) {
    $query = [];
    if ($route !== '') { $query['r'] = $route; }
    foreach ($params as $key => $value) { $query[$key] = $value; }
    return base_url() . '/index.php' . ($query ? '?' . http_build_query($query) : '');
}

function asset($path) {
    return base_url() . '/public/' . ltrim($path, '/');
}

function redirect($route, $params = []) {
    header('Location: ' . url($route, $params));
    exit;
}

function flash($type, $message) {
    $_SESSION['flash'][] = [$type, $message];
}

function get_flash() {
    $messages = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
    unset($_SESSION['flash']);
    return $messages;
}

function is_post() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function selected($a, $b) {
    return ((string)$a === (string)$b) ? 'selected' : '';
}

// Show an error page (403, 404, 500) and stop
function show_error($code) {
    http_response_code($code);
    $title = 'Error ' . $code;
    include BASE_PATH . '/app/views/layout/header.php';
    include BASE_PATH . '/app/views/errors/' . $code . '.php';
    include BASE_PATH . '/app/views/layout/footer.php';
    exit;
}
