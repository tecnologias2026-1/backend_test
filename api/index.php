<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(200);
  exit();
}

function normalizeRequestPath(): string {
  $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
  $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

  if ($scriptDir !== '/' && strpos($requestPath, $scriptDir) === 0) {
    $requestPath = substr($requestPath, strlen($scriptDir));
  }

  if ($requestPath === false || $requestPath === '') {
    return '/';
  }

  if (strpos($requestPath, '/index.php') === 0) {
    $requestPath = substr($requestPath, strlen('/index.php')) ?: '/';
  }

  $normalizedPath = '/' . trim($requestPath, '/');

  return $normalizedPath === '/' ? $normalizedPath : rtrim($normalizedPath, '/');
}

function dispatchRequest(string $method, string $path): void {
  $routes = [
    '/ingresos' => [
      'file' => __DIR__ . '/../routes/ingresos.php',
      'handler' => 'handleIngresosRoutes',
    ],
  ];

  foreach ($routes as $prefix => $route) {
    if ($path === $prefix || strpos($path, $prefix . '/') === 0) {
      require_once $route['file'];
      $route['handler']($method, $path);
      return;
    }
  }

  if ($path === '/') {
    http_response_code(200);
    echo json_encode(['message' => 'Servidor backend activo']);
    return;
  }

  http_response_code(404);
  echo json_encode(['error' => 'Ruta no encontrada']);
}

$method = $_SERVER['REQUEST_METHOD'];
$path = normalizeRequestPath();

dispatchRequest($method, $path);
?>
