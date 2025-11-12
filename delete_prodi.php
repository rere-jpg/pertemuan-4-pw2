<?php
require_once 'config.php';
$conn = Database::getInstance()->getConnection();

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM prodi WHERE id=:id");
$stmt->execute([':id' => $id]);

echo "Data berhasil dihapus! <a href='read_prodi.php'>Kembali</a>";
