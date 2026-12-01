<?php
if (!defined("APP")) exit;
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("kategori/index");
}
csrf_check();
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$db = new Database();
if ($id && $db->delete("kategori", ["id" => $id])) {
    flash("Kategori berhasil dihapus.");
} else {
    flash("Kategori gagal dihapus.", "error");
}
redirect("kategori/index");
