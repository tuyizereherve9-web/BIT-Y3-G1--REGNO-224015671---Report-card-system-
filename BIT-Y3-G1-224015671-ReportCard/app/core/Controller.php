<?php
// Base controller: every controller extends this one.
class Controller {
    // Show a view inside the common header and footer
    protected function render($view, $data = []) {
        extract($data);
        include BASE_PATH . '/app/views/layout/header.php';
        include BASE_PATH . '/app/views/' . $view . '.php';
        include BASE_PATH . '/app/views/layout/footer.php';
    }

    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    // Data-changing actions must be POST with a valid CSRF token
    protected function requirePost() {
        if (!is_post()) {
            http_response_code(405);
            die('Method not allowed.');
        }
        Csrf::verify();
    }
}
