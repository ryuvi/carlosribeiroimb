<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/autoloader.php';

$routes = require __DIR__ . '/config/routes.php';

session_start();

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = rtrim($requestUri, '/');
if ($requestUri === '') $requestUri = '/';

$matchedRoute = null;
$params = array();

// Loop nas rotas para encontrar correspondência
foreach ($routes as $route => $handler) {
    $pattern = preg_replace('#:([\w]+)#', '([^/]+)', $route);
    $pattern = '#^' . $pattern . '$#';

    error_log("Checando rota: $route");
    error_log("Regex gerado: $pattern");
    error_log("Request URI: $requestUri");

    if (preg_match($pattern, $requestUri, $matches)) {
        error_log(">>> MATCH ENCONTRADO <<<");
        error_log("Handler: " . print_r($handler, true));
        error_log("Parâmetros capturados: " . print_r($matches, true));

        array_shift($matches);
        $matchedRoute = $handler;

        preg_match_all('#:([\w]+)#', $route, $paramNames);
        if (!empty($paramNames[1])) {
            foreach ($paramNames[1] as $index => $name) {
                $params[$name] = $matches[$index];
            }
        }
        break;
    }
}


if (!$matchedRoute) {
    header("HTTP/1.1 404 Not Found");
    header('Location: /404');
    exit;
}

$controllerName = $matchedRoute[0];
$method = $matchedRoute[1];

try {
    $controller = new $controllerName();
} catch (Exception $e) {
    header("HTTP/1.1 500 Internal Server Error");
    echo "Erro ao instanciar o controlador: " . $e->getMessage();
    exit;
}

if (!method_exists($controller, $method)) {
    header("HTTP/1.1 500 Internal Server Error");
    echo "Método '$method' não encontrado no controlador '$controllerName'.";
    exit;
}

// Executa o método com os parâmetros da rota
call_user_func_array(array($controller, $method), $params);