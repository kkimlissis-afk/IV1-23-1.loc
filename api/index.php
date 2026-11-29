<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    spl_autoload_register(function (string $className) {
        $file = __DIR__ . '/../' . str_replace('\\', '/', $className . '.php');
        if (file_exists($file)) {
            require_once $file;
        }
    });

    $method = $_SERVER['REQUEST_METHOD'];
    $route = trim($_GET['route'] ?? '', '/');
    
    if (strpos($route, 'api/') !== 0) {
        $route = 'api/' . $route;
    }
    
    $routes = require __DIR__ . '/../src/config/routes_api.php';

    $isRouteFound = false;
    $matchedControllerAndAction = null;
    $matches = [];

    foreach ($routes as $pattern => $controllerAndAction) {
        if (preg_match($pattern, $route, $matches)) {
            $isRouteFound = true;
            $matchedControllerAndAction = $controllerAndAction;
            break; 
        }
    }

    if (!$isRouteFound) {
        header('Content-Type: application/json');
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
        exit;
    }

    unset($matches[0]);
    $matches = array_values($matches);

    if (!isset($matchedControllerAndAction[$method])) {
        header('Content-Type: application/json');
        http_response_code(405);
        echo json_encode(['error' => "Method {$method} not allowed"]);
        exit;
    }

    $actionName = $matchedControllerAndAction[$method];
    $controllerName = $matchedControllerAndAction[0];

    $controller = new $controllerName();
    
    $controller->$actionName(...$matches);

} catch (\src\exceptions\DbException $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['error' => 'DB Error: ' . $e->getMessage()]);
} catch (\src\exceptions\UnauthorizedException $e) {
    header('WWW-Authenticate: Basic realm="API"');
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(401);
    echo json_encode(['error' => $e->getMessage() ?: 'Необходима авторизация'], JSON_UNESCAPED_UNICODE);
} catch (\src\exceptions\ForbiddenException $e) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(403);
    echo json_encode(['error' => $e->getMessage() ?: 'Доступ запрещен'], JSON_UNESCAPED_UNICODE);
} catch (\Throwable $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['error' => 'Server Error: ' . $e->getMessage()]);
}
