<?php
require_once 'config.php';
$conn = Database::getInstance()->getConnection();

$stmt = $conn->query("SELECT * FROM prodi");
echo "<table border='1'>
<tr><th>ID</th><th>Kode</th><th>Prodi</th><th>Status</th><th>Jenjang</th><th>Kaprodi</th><th>Fakultas</th><th>Aksi</th></tr>";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['kode_prodi']}</td>
        <td>{$row['nama_prodi']}</td>
        <td>{$row['status']}</td>
        <td>{$row['jenjang']}</td>
        <td>{$row['kaprodi']}</td>
        <td>{$row['fakultas']}</td>
        <td>
          <a href='update_prodi.php?id={$row['id']}'>Edit</a> |
          <a href='delete_prodi.php?id={$row['id']}'>Hapus</a>
        </td>
    </tr>";
}
echo "</table>";
