
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/TaskController.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

header('Content-Type: application/json; charset=UTF-8');

try {
    $database = new Database();
    $db = $database->connect();

    $auth = new AuthController($db);
    $tasks = new TaskController($db);
    $middleware = new AuthMiddleware($db);

    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    $base = '/TaskFlow/public';
    $path = substr($path, strlen($base));
    $path = '/' . trim($path, '/');

    $data = json_decode(file_get_contents('php://input'), true) ?? [];

    // REGISTER
    if ($method === 'POST' && $path === '/register') {

        $result = $auth->register($data);

    // LOGIN
    } elseif ($method === 'POST' && $path === '/login') {

        $result = $auth->login($data);

    // TASKS: GET, POST, PUT, DELETE
    } elseif (preg_match('#^/tasks(?:/(\d+))?$#', $path, $matches)) {

        $userId = $middleware->authenticate();
        $id = isset($matches[1]) ? (int) $matches[1] : null;

        if ($method === 'GET' && $id === null) {

            $result = $tasks->index($userId, $_GET);

        } elseif ($method === 'GET' && $id !== null) {

            $result = $tasks->show($id, $userId);

        } elseif ($method === 'POST' && $id === null) {

            $result = $tasks->store($userId, $data);

        } elseif ($method === 'PUT' && $id !== null) {

            $result = $tasks->update($id, $userId, $data);

        } elseif ($method === 'DELETE' && $id !== null) {

            $result = $tasks->destroy($id, $userId);

        } else {

            http_response_code(405);
            $result = ['message' => 'Method not allowed'];
        }

    // COMPLETE TASK
    } elseif (
        $method === 'PATCH' &&
        preg_match('#^/tasks/(\d+)/complete$#', $path, $matches)
    ) {

        $userId = $middleware->authenticate();
        $result = $tasks->complete((int) $matches[1], $userId);

    // LOGOUT
    } elseif ($method === 'POST' && $path === '/logout') {

        $userId = $middleware->authenticate();

        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if (!preg_match('/^Bearer\s+(.+)$/i', $header, $matches)) {
            http_response_code(401);
            $result = ['message' => 'Invalid authorization header'];
        } else {
            $token = trim($matches[1]);
            $result = $auth->logout($userId, $token);
        }

    // UNKNOWN ROUTE
    } else {

        http_response_code(404);
        $result = ['message' => 'Route not found'];
    }

    echo json_encode($result, JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    if (http_response_code() < 400) {
        http_response_code(
            $e instanceof RuntimeException ? 401 : 500
        );
    }

    echo json_encode([
        'message' => $e instanceof RuntimeException
            ? $e->getMessage()
            : 'Internal server error'
    ], JSON_UNESCAPED_UNICODE);
}
