<?php if (!defined("APP")) exit; ?>
<h2>Daftar Kategori</h2>
<p><a class="btn" href="<?= e(BASE_URL) ?>/kategori/tambah">Tambah Kategori</a></p>
<?php
$db = new Database();
$daftar = $db->get("kategori", [], "nama ASC");
if (empty($daftar)): ?>
<p>Belum ada kategori.</p>
<?php else: ?>
<table>
<tr><th>No</th><th>Nama Kategori</th><th>Aksi</th></tr>
<?php foreach ($daftar as $i => $k): ?>
<tr>
<td><?= $i + 1 ?></td>
<td><?= e($k["nama"]) ?></td>
<td>
<a class="btn" href="<?= e(BASE_URL) ?>/kategori/ubah?id=<?= (int)$k["id"] ?>">Ubah</a>
<form class="inline-form" method="post" action="<?= e(BASE_URL) ?>/kategori/hapus"
      onsubmit="return confirm('Hapus kategori ini?');">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<input type="hidden" name="id" value="<?= (int)$k["id"] ?>">
<button type="submit" class="danger">Hapus</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
