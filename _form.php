<?php
/** Bagian bersama tambah/ubah kategori. Butuh: $mode dan $kategori (array|null). */
if (!defined("APP")) exit;
if (!isset($db)) $db = new Database();

$values = ["nama" => $mode === "ubah" ? $kategori["nama"] : ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $values["nama"] = trim((string)($_POST["nama"] ?? ""));
    if ($values["nama"] === "") {
        $errors["nama"] = "Nama kategori wajib diisi.";
    } elseif (mb_strlen($values["nama"]) > 100) {
        $errors["nama"] = "Nama kategori maksimal 100 karakter.";
    }
    if (empty($errors)) {
        if ($mode === "ubah") {
            $ok = $db->update("kategori", ["nama" => $values["nama"]], ["id" => (int)$kategori["id"]]);
            flash($ok ? "Kategori berhasil diperbarui." : "Kategori gagal diperbarui.", $ok ? "success" : "error");
        } else {
            $ok = $db->insert("kategori", ["nama" => $values["nama"]]);
            flash($ok ? "Kategori berhasil disimpan." : "Kategori gagal disimpan.", $ok ? "success" : "error");
        }
        redirect("kategori/index");
    }
}

$action = $mode === "ubah" ? BASE_URL . "/kategori/ubah?id=" . (int)$kategori["id"] : "";
$form = new Form($action, $mode === "ubah" ? "Simpan Perubahan" : "Simpan Kategori");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "maxlength" => 100]);
$form->setValues($values);
$form->setErrors($errors);
$form->setCsrf(csrf_token());
?>
<h2><?= $mode === "ubah" ? "Ubah Kategori" : "Tambah Kategori" ?></h2>
<?php $form->displayForm(); ?>
<p><a href="<?= e(BASE_URL) ?>/kategori/index">&laquo; Kembali ke daftar</a></p>
