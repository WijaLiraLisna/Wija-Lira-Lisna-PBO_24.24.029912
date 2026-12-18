<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;

class ItemRepository
{
    public function __construct(private PDO $pdo) {}

    /** @return array<int, array<string, mixed>> */
    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM items ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM items WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /** @param array{code: string, name: string, category: string, status: string} $data */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO items (code, name, category, status)
                VALUES (:code, :name, :category, :status)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'code'     => $data['code'],
            'name'     => $data['name'],
            'category' => $data['category'],
            'status'   => $data['status'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /** @param array{code: string, name: string, category: string, status: string} $data */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE items
                SET code = :code, name = :name, category = :category, status = :status
                WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id'       => $id,
            'code'     => $data['code'],
            'name'     => $data['name'],
            'category' => $data['category'],
            'status'   => $data['status'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM items WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
