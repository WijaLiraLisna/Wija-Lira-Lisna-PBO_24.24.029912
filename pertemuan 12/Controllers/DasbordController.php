<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\ItemModel;

class DashboardController
{
    public function __construct(private ItemModel $model) {}

    public function index(): void
    {
        $totalItems = $this->model->countAll();
        $title = 'Dashboard Proyek';
        $view = __DIR__ . '/../Views/dashboard/index.php';
        require __DIR__ . '/../Views/layout.php';
    }
}
