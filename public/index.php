<?php

use CursoMVC\Controller\Erro404Controller;
use Psr\Log\LoggerInterface;

require_once __DIR__ . '/../vendor/autoload.php';

$routes = require_once __DIR__ . '/../config/routes.php';

// dependency injection container
/** @var PSR\Container\ContainerInterface $diContainer*/
$diContainer = require_once __DIR__ . '/../config/dependencies.php';
$logger = $diContainer->get(LoggerInterface::class);

$pathInfo = $_SERVER['PATH_INFO'] ?? '/';
$httpMethod = $_SERVER['REQUEST_METHOD'];

$key = "$httpMethod|$pathInfo";

// ini_set('session.cookie_secure', $_SERVER["REQUEST_SCHEME"] == "https");
session_name(hash("sha512", md5("PHPSESSIONID_" . '/')));
ini_set('session.cookie_lifetime', 86400);
ini_set('session.cookie_path', '/');
ini_set('session.cookie_httponly', true);
ini_set('session.cookie_samesite', 'Lax');
session_start();
$_SESSION['_heartbeat'] = time();

$loginRoute = $pathInfo === '/login';
if (!array_key_exists('logado', $_SESSION) && !$loginRoute) {
    header('Location: /login');
    return;
}

if (array_key_exists($key, $routes)) {
    $controllerClass = $routes["$httpMethod|$pathInfo"];

    $controller = $diContainer->get($controllerClass);
} else {
    $controller = new Erro404Controller($logger);
}

$psr17Factory = new \Nyholm\Psr7\Factory\Psr17Factory();

$creator = new \Nyholm\Psr7Server\ServerRequestCreator(
    $psr17Factory, // ServerRequestFactory
    $psr17Factory, // UriFactory
    $psr17Factory, // UploadedFileFactory
    $psr17Factory  // StreamFactory
);

$request = $creator->fromGlobals();

/** @var \PSR\Http\Server\RequestHandlerInterface $controller */
$response = $controller->handle($request);

http_response_code($response->getStatusCode());

// pra cada response ele pega o nome do cabeçalho e o valor do array com os possíveis valores
// para o cabeçalho location isso não faz sentido, mas para requisições q podem ter mais de um formato sim.
foreach ($response->getHeaders() as $name => $values) {
    foreach ($values as $value) {
        header(sprintf('%s: %s', $name, $value), false);
    }
}

echo $response->getBody();
