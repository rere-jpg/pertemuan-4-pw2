<?php
require_once 'config.php';
$conn = Database::getInstance()->getConnection();

if (isset($_POST['simpan'])) {
    $sql = "INSERT INTO prodi (kode_prodi, nama_prodi, status, jenjang, kaprodi, fakultas)
            VALUES (:kode_prodi, :nama_prodi, :status, :jenjang, :kaprodi, :fakultas)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':kode_prodi' => $_POST['kode_prodi'],
        ':nama_prodi' => $_POST['nama_prodi'],
        ':status' => $_POST['status'],
        ':jenjang' => $_POST['jenjang'],
        ':kaprodi' => $_POST['kaprodi'],
        ':fakultas' => $_POST['fakultas']
    ]);
    echo "Data prodi berhasil disimpan!";
}
?>

<form method="POST">
    Kode Prodi: <input type="text" name="kode_prodi"><br>
    Nama Prodi: <input type="text" name="nama_prodi"><br>
    Status:
    <select name="status">
        <option value="Aktif">Aktif</option>
        <option value="Tidak Aktif">Tidak Aktif</option>
    </select><br>
    Jenjang: <input type="text" name="jenjang"><br>
    Kaprodi: <input type="text" name="kaprodi"><br>
    Fakultas: <input type="text" name="fakultas"><br>
    <button type="submit" name="simpan">Simpan</button>
</form>