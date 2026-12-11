<?php
// Front controller: every request comes through this file.
// URL pattern: index.php?r=controller/action  (example: index.php?r=students/edit&id=3)
define('BASE_PATH', __DIR__);

require BASE_PATH . '/app/config/config.php';
foreach (['helpers', 'Database', 'Csrf', 'Auth', 'Validator', 'Grade', 'Controller'] as $file) {
    require BASE_PATH . '/app/core/' . $file . '.php';
}
foreach (['UserModel', 'StudentModel', 'SubjectModel', 'MarkModel'] as $file) {
    require BASE_PATH . '/app/models/' . $file . '.php';
}
foreach (['Auth', 'Dashboard', 'Student', 'Subject', 'User', 'Mark', 'Report', 'Api'] as $file) {
    require BASE_PATH . '/app/controllers/' . $file . 'Controller.php';
}

Auth::start();

// Only these controllers can be reached from the URL
$routes = [
    'auth'      => 'AuthController',
    'dashboard' => 'DashboardController',
    'students'  => 'StudentController',
    'subjects'  => 'SubjectController',
    'users'     => 'UserController',
    'marks'     => 'MarkController',
    'report'    => 'ReportController',
    'api'       => 'ApiController',
];

$route  = isset($_GET['r']) ? $_GET['r'] : (Auth::check() ? 'dashboard/index' : 'auth/login');
$parts  = explode('/', $route);
$name   = $parts[0];
$action = isset($parts[1]) ? $parts[1] : 'index';

if (!isset($routes[$name]) || !preg_match('/^[a-z]+$/', $action)) {
    show_error(404);
}

$controller = new $routes[$name]();
if (!is_callable([$controller, $action])) {
    show_error(404);
}

try {
    $controller->$action();
} catch (PDOException $e) {
    error_log($e->getMessage());     // details go to the server log, not to the user
    show_error(500);
}
