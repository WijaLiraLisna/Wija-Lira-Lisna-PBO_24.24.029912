<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\ItemModel;

class ItemController
{
    public function __construct(private ItemModel $model) {}

    public function index(): void
    {
        $items = $this->model->all();
        $title = 'Daftar Data';
        $view = __DIR__ . '/../Views/items/index.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function createForm(?string $error = null): void
    {
        $title = 'Tambah Data';
        $view = __DIR__ . '/../Views/items/create.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function store(): void
    {
        $data = $this->sanitizeInput($_POST);
        if ($data['code'] === '' || $data['name'] === '' || $data['category'] === '') {
            $this->createForm('Kode, nama, dan kategori wajib diisi.');
            return;
        }

        $this->model->create($data);
        header('Location: /items');
        exit;
    }

    public function editForm(array $params, ?string $error = null): void
    {
        $id = (int) ($params['id'] ?? 0);
        $item = $this->model->find($id);
        if (!$item) {
            http_response_code(404);
            echo 'Data tidak ditemukan';
            return;
        }

        $title = 'Ubah Data';
        $view = __DIR__ . '/../Views/items/edit.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function update(array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        $data = $this->sanitizeInput($_POST);

        if ($data['code'] === '' || $data['name'] === '' || $data['category'] === '') {
            $this->editForm(['id' => (string) $id], 'Kode, nama, dan kategori wajib diisi.');
            return;
        }

        $this->model->update($id, $data);
        header('Location: /items');
        exit;
    }

    public function destroy(array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        $this->model->delete($id);
        header('Location: /items');
        exit;
    }

    /** @param array<string, mixed> $input
     *  @return array{code: string, name: string, category: string, status: string} */
    private function sanitizeInput(array $input): array
    {
        return [
            'code'     => trim((string) ($input['code'] ?? '')),
            'name'     => trim((string) ($input['name'] ?? '')),
            'category' => trim((string) ($input['category'] ?? '')),
            'status'   => (($input['status'] ?? 'aktif') === 'nonaktif') ? 'nonaktif' : 'aktif',
        ];
    }
}
