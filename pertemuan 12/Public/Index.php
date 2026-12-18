<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__ . '/../app/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require_once __DIR__ . '/../config/Database.php';

use App\Controllers\DashboardController;
use App\Controllers\ItemController;
use App\Core\Router;
use App\Models\ItemModel;

$pdo = (new Database())->getConnection();
$model = new ItemModel($pdo);
$dashboard = new DashboardController($model);
$items = new ItemController($model);

$router = new Router();
$router->get('/', fn() => $dashboard->index());
$router->get('/items', fn() => $items->index());
$router->get('/items/create', fn() => $items->createForm());
$router->post('/items', fn() => $items->store());
$router->get('/items/{id}/edit', fn(array $p) => $items->editForm($p));
$router->post('/items/{id}/update', fn(array $p) => $items->update($p));
$router->post('/items/{id}/delete', fn(array $p) => $items->destroy($p));

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
