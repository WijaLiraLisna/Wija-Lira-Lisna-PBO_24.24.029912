<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Repositories/ItemRepository.php';
require_once __DIR__ . '/../src/Security/SqlInjectionDemo.php';

use App\Config\Database;
use App\Repositories\ItemRepository;
use App\Security\SqlInjectionDemo;

$pdo = (new Database())->getConnection();
$repo = new ItemRepository($pdo);
$demo = new SqlInjectionDemo($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $repo->delete((int) $_POST['delete_id']);
    header('Location: index.php?deleted=1');
    exit;
}

$codeFilter = trim((string) ($_GET['code'] ?? ''));
$mode = ($_GET['mode'] ?? 'safe') === 'vulnerable' ? 'vulnerable' : 'safe';

if ($codeFilter !== '') {
    $items = $mode === 'vulnerable'
        ? $demo->searchVulnerable($codeFilter)
        : $demo->searchSafe($codeFilter);
} else {
    $items = $repo->findAll();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Data - PDO CRUD</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 2rem auto; }
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    .toolbar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
  </style>
</head>
<body>
  <h1>Daftar Data Entitas</h1>

  <div class="toolbar">
    <a href="create.php">+ Tambah Data</a>
    <form method="GET" style="display:flex; gap:6px;">
      <input type="text" name="code" placeholder="Uji kode (mis. ' OR '1'='1)" value="<?= e($codeFilter) ?>">
      <select name="mode">
        <option value="safe" <?= $mode === 'safe' ? 'selected' : '' ?>>PDO Aman</option>
        <option value="vulnerable" <?= $mode === 'vulnerable' ? 'selected' : '' ?>>Rentan SQLi</option>
      </select>
      <button type="submit">Cari</button>
      <a href="index.php">Reset</a>
    </form>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= (int) $item['id'] ?></td>
          <td><?= e((string) $item['code']) ?></td>
          <td><?= e((string) $item['name']) ?></td>
          <td><?= e((string) $item['category']) ?></td>
          <td><?= e((string) $item['status']) ?></td>
          <td>
            <form method="POST" onsubmit="return confirm('Hapus data ini?');" style="display:inline;">
              <input type="hidden" name="delete_id" value="<?= (int) $item['id'] ?>">
              <button type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
