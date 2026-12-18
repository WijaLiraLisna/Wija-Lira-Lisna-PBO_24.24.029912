<h1>Ubah Data</h1>
<?php if (!empty($error)): ?><p style="color:red;"><?= e($error) ?></p><?php endif; ?>
<form method="POST" action="/items/<?= e($item['id']) ?>/update" style="display:grid; gap:10px; max-width:420px;">
  <label>Kode <input type="text" name="code" value="<?= e($item['code']) ?>" required></label>
  <label>Nama <input type="text" name="name" value="<?= e($item['name']) ?>" required></label>
  <label>Kategori <input type="text" name="category" value="<?= e($item['category']) ?>" required></label>
  <label>Status
    <select name="status">
      <option value="aktif" <?= $item['status'] === 'aktif' ? 'selected' : '' ?>>aktif</option>
      <option value="nonaktif" <?= $item['status'] === 'nonaktif' ? 'selected' : '' ?>>nonaktif</option>
    </select>
  </label>
  <button type="submit">Perbarui</button>
</form>
