<?php
require_once 'config.php';
$conn = Database::getInstance()->getConnection();

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM prodi WHERE id=:id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['update'])) {
    $sql = "UPDATE prodi SET kode_prodi=:kode_prodi, nama_prodi=:nama_prodi, status=:status, 
            jenjang=:jenjang, kaprodi=:kaprodi, fakultas=:fakultas WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':kode_prodi' => $_POST['kode_prodi'],
        ':nama_prodi' => $_POST['nama_prodi'],
        ':status' => $_POST['status'],
        ':jenjang' => $_POST['jenjang'],
        ':kaprodi' => $_POST['kaprodi'],
        ':fakultas' => $_POST['fakultas'],
        ':id' => $id
    ]);
    echo "Data berhasil diupdate!";
}
?>

<form method="POST">
    Kode Prodi: <input type="text" name="kode_prodi" value="<?= $data['kode_prodi'] ?>"><br>
    Nama Prodi: <input type="text" name="nama_prodi" value="<?= $data['nama_prodi'] ?>"><br>
    Status:
    <select name="status">
        <option value="Aktif" <?= $data['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="Tidak Aktif" <?= $data['status'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
    </select><br>
    Jenjang: <input type="text" name="jenjang" value="<?= $data['jenjang'] ?>"><br>
    Kaprodi: <input type="text" name="kaprodi" value="<?= $data['kaprodi'] ?>"><br>
    Fakultas: <input type="text" name="fakultas" value="<?= $data['fakultas'] ?>"><br>
    <button type="submit" name="update">Update</button>
</form>