<h1>Daftar Data</h1>
<table>
  <thead>
    <tr>
      <th>ID</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Status</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($items as $item): ?>
      <tr>
        <td><?= e($item['id']) ?></td>
        <td><?= e($item['code']) ?></td>
        <td><?= e($item['name']) ?></td>
        <td><?= e($item['category']) ?></td>
        <td><?= e($item['status']) ?></td>
        <td>
          <a href="/items/<?= e($item['id']) ?>/edit">Ubah</a>
          <form method="POST" action="/items/<?= e($item['id']) ?>/delete" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
            <button type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
