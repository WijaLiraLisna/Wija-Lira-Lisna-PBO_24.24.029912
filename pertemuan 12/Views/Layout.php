<?php
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= e($title ?? 'MVC OOP') ?></title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 920px; margin: 2rem auto; }
    nav { display: flex; gap: 12px; margin-bottom: 1.5rem; }
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
  </style>
</head>
<body>
  <nav>
    <a href="/">Dashboard</a>
    <a href="/items">Daftar Data</a>
    <a href="/items/create">+ Tambah</a>
  </nav>
  <?php require $view; ?>
</body>
</html>
