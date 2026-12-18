<h1>Tambah Data</h1>
<?php if (!empty($error)): ?><p style="color:red;"><?= e($error) ?></p><?php endif; ?>
<form method="POST" action="/items" style="display:grid; gap:10px; max-width:420px;">
  <label>Kode <input type="text" name="code" required></label>
  <label>Nama <input type="text" name="name" required></label>
  <label>Kategori <input type="text" name="category" required></label>
  <label>Status
    <select name="status">
      <option value="aktif">aktif</option>
      <option value="nonaktif">nonaktif</option>
    </select>
  </label>
  <button type="submit">Simpan</button>
</form>
