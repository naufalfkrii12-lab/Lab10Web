<?php
if (!defined("APP")) exit;
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$db = new Database();
$kategori = $id ? $db->find("kategori", $id) : null;
if (!$kategori) {
    http_response_code(404);
    echo "<h2>404 - Kategori tidak ditemukan</h2>";
    return;
}
$mode = "ubah";
require __DIR__ . "/_form.php";
