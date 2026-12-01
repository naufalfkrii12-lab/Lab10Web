<?php
// Integrasi class Form dan Database (Bagian 6) + latihan Database (Latihan 3).
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";
$values = [];

try {
    $db = new Database();
} catch (Throwable $e) {
    $db = null;
    $pesan = "Koneksi database gagal. Periksa config.php dan service MySQL.";
}

if ($db && $_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["hapus_id"])) {
        $id = filter_var($_POST["hapus_id"], FILTER_VALIDATE_INT);
        $pesan = ($id && $db->deleteUser($id)) ? "Data berhasil dihapus." : "Data gagal dihapus.";
    } else {
        $nama  = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $values = ["nama" => $nama, "email" => $email];
        if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Nama wajib diisi dan email harus valid.";
        } else {
            try {
                $pesan = $db->insertUser($nama, $email)
                    ? "Data berhasil disimpan." : "Data gagal disimpan.";
                if ($pesan === "Data berhasil disimpan.") $values = [];
            } catch (mysqli_sql_exception $e) {
                error_log($e->getMessage());
                $pesan = $e->getCode() === 1062
                    ? "Email sudah terdaftar."
                    : "Terjadi kesalahan saat menyimpan data.";
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $pesan = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->setValues($values);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Pengguna</title>
<link rel="stylesheet" href="assets/css/style.css"></head>
<body style="padding:20px">
<h2>Form Input User (OOP)</h2>
<?php if ($pesan !== ""): ?>
<p class="alert <?= strpos($pesan, "berhasil") !== false ? "success" : "error" ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>

<?php if ($db): ?>
<h3>Daftar User</h3>
<table style="max-width:640px">
<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
<?php foreach ($db->getAllUsers() as $u): ?>
<tr>
<td><?= (int)$u["id"] ?></td>
<td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
<td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
<td>
<form method="post" onsubmit="return confirm('Hapus user ini?');">
<input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
<button type="submit" class="danger">Hapus</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</body>
</html>
