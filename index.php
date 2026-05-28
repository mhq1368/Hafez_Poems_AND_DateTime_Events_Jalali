<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/helpers/response.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/falController.php';
require_once __DIR__ . '/controllers/dateController.php';
require_once __DIR__ . '/helpers/rateLimiter.php';


$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$baseUrl = $scheme . '://' . $host . '/api';

$method = $_SERVER['REQUEST_METHOD'];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');

/*
|--------------------------------------------------------------------------
| حذف base path
|--------------------------------------------------------------------------
| اگر آدرس این باشد:
| http://localhost/api/fal
|
| بعد از حذف base path، فقط این می‌ماند:
| fal
*/
$basePath = 'api';

if (strtolower($uri) === strtolower($basePath)) {
    $uri = '';
} elseif (strtolower(substr($uri, 0, strlen($basePath . '/'))) === strtolower($basePath . '/')) {
    $uri = substr($uri, strlen($basePath) + 1);
}

$routes = $uri === '' ? [] : explode('/', $uri);

$falController = new falController($pdo);
$dateController = new dateController($pdo);

/*
|--------------------------------------------------------------------------
| صفحه اصلی
|--------------------------------------------------------------------------
*/
if ($uri === '') {
    jsonResponse([
        'status' => true,
        'message' => 'Welcome to API',
        'routes' => [
            'GET /api/fal',
            'GET /api/fals',
            'GET /api/fal/{id}',
            'GET /api/date/now',
            'GET /api/date/today-events',
            'GET /api/date/all-events',
            'GET /api/date/events/{month}/{day}'
        ]
    ]);
}

/*
|--------------------------------------------------------------------------
| GET /api/fal
|--------------------------------------------------------------------------
*/
if ($method === 'GET' && $uri === 'fal') {
    $falController->random();
    exit;
}

/*
|--------------------------------------------------------------------------
| GET /api/fals
|--------------------------------------------------------------------------
*/
if ($method === 'GET' && $uri === 'fals') {
    $falController->all();
    exit;
}

/*
|--------------------------------------------------------------------------
| GET /api/fal/{id}
|--------------------------------------------------------------------------
*/
if (
    $method === 'GET' &&
    isset($routes[0], $routes[1]) &&
    $routes[0] === 'fal' &&
    is_numeric($routes[1])
) {
    $falController->show((int) $routes[1]);
    exit;
}

/*
|--------------------------------------------------------------------------
| GET /api/date/now
|--------------------------------------------------------------------------
| تاریخ و ساعت شمسی و میلادی فعلی
*/
if (
    $method === 'GET' &&
    isset($routes[0], $routes[1]) &&
    $routes[0] === 'date' &&
    $routes[1] === 'now'
) {
    $dateController->now();
    exit;
}

/*
|--------------------------------------------------------------------------
| GET /api/date/today-events
|--------------------------------------------------------------------------
| مناسبت‌های امروز شمسی
*/
if (
    $method === 'GET' &&
    isset($routes[0], $routes[1]) &&
    $routes[0] === 'date' &&
    $routes[1] === 'today-events'
) {
    $dateController->todayEvents();
    exit;
}

/*
|--------------------------------------------------------------------------
| GET /api/date/all-events
|--------------------------------------------------------------------------
| همه مناسبت‌های شمسی
*/
if (
    $method === 'GET' &&
    isset($routes[0], $routes[1]) &&
    $routes[0] === 'date' &&
    $routes[1] === 'all-events'
) {
    $dateController->allEvents();
    exit;
}

/*
|--------------------------------------------------------------------------
| GET /api/date/events/{month}/{day}
|--------------------------------------------------------------------------
| مثال:
| /api/date/events/1/1
| /api/date/events/9/30
*/
if (
    $method === 'GET' &&
    isset($routes[0], $routes[1], $routes[2], $routes[3]) &&
    $routes[0] === 'date' &&
    $routes[1] === 'events' &&
    is_numeric($routes[2]) &&
    is_numeric($routes[3])
) {
    $dateController->eventsByJalaliDate($routes[2], $routes[3]);
    exit;
}

/*
|--------------------------------------------------------------------------
| GET /api/docs
|--------------------------------------------------------------------------
| نمایش صفحه مستندات
*/
if ($method === 'GET' && $uri === 'docs/date') {
    header('Content-Type: text/html; charset=utf-8');
    require __DIR__ . '/docs/docs_date_api.php';
    exit;
}


if ($method === 'GET' && $uri === 'docs/faal') {
    header('Content-Type: text/html; charset=utf-8');
    require __DIR__ . '/docs/docs_fal_api.php';
    exit;
}





/*
|--------------------------------------------------------------------------
| GET /api/docs/assets/style.css
|--------------------------------------------------------------------------
| فایل استایل مستندات
*/
if (
    $method === 'GET' &&
    isset($routes[0], $routes[1], $routes[2]) &&
    $routes[0] === 'docs' &&
    $routes[1] === 'assets' &&
    $routes[2] === 'style.css'
) {
    header('Content-Type: text/css; charset=utf-8');
    readfile(__DIR__ . '/docs/assets/style.css');
    exit;
}


/*
|--------------------------------------------------------------------------
| GET /api/docs/assets/script.js
|--------------------------------------------------------------------------
| فایل جاوااسکریپت مستندات
*/
if (
    $method === 'GET' &&
    isset($routes[0], $routes[1], $routes[2], $routes[3]) &&
    $routes[0] === 'docs' &&
    $routes[1] === 'assets' &&
    $routes[2] === 'script' &&
    $routes[3] === 'copy.js'
) {
    header('Content-Type: application/javascript; charset=utf-8');
    readfile(__DIR__ . '/docs/assets/script/copy.js');
    exit;
}


/*
|--------------------------------------------------------------------------
| اگر هیچ روتی پیدا نشد
|--------------------------------------------------------------------------
*/


    http_response_code(404);
    require_once __DIR__ . '/docs/404.php';
    exit;







// jsonResponse([
//     'status' => false,
//     'message' => 'Route not found',
//     'debug_uri' => $uri,
//     'request_uri' => $_SERVER['REQUEST_URI']
// ], 404);
