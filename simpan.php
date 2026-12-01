<?php
// Penerima POST dari form_input.php; menampilkan kembali data dengan escaping HTML.
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title>
<link rel="stylesheet" href="assets/css/style.css"></head>
<body style="padding:20px">
<h2>Data yang Dikirim</h2>
<?php if ($_SERVER["REQUEST_METHOD"] !== "POST"): ?>
<p>Tidak ada data. Silakan isi <a href="form_input.php">form</a> terlebih dahulu.</p>
<?php else: ?>
<table style="max-width:640px">
<?php foreach ($_POST as $key => $val): ?>
<tr>
<th><?= e($key) ?></th>
<td>
<?php
if ($key === "pass") {
    echo "(disembunyikan, " . strlen((string)$val) . " karakter)";
} elseif (is_array($val)) {
    echo e(implode(", ", $val));
} else {
    echo nl2br(e($val));
}
?>
</td>
</tr>
<?php endforeach; ?>
</table>
<p><a href="form_input.php">&laquo; Kembali</a></p>
<?php endif; ?>
</body>
</html>
