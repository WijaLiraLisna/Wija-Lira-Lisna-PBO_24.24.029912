<?php
declare(strict_types=1);

namespace App\Security;

use PDO;

class SqlInjectionDemo
{
    public function __construct(private PDO $pdo) {}

    /**
     * RENTAN: String interpolation langsung ke query.
     * Contoh payload uji: "' OR '1'='1"
     * @return array<int, array<string, mixed>>
     */
    public function searchVulnerable(string $codeInput): array
    {
        $sql = "SELECT * FROM items WHERE code = '" . $codeInput . "'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * AMAN: Menggunakan PDO prepared statement + parameter binding.
     * Payload "' OR '1'='1" diperlakukan sebagai literal string, bukan SQL.
     * @return array<int, array<string, mixed>>
     */
    public function searchSafe(string $codeInput): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM items WHERE code = :code');
        $stmt->execute(['code' => $codeInput]);
        return $stmt->fetchAll();
    }
}
