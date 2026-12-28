<?php
include "koneksi.php";

$id = isset ($_GET['id']) ? $_GET['id'] : '';

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE Id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data mahasiswa tidak ditemukan. ID yang diterima: " . htmlspecialchars($id));
}
?>

if (isset($_POST['simpan'])) {
    $nama_depan = $_POST['nama_depan'];
    $nama_belakang = $_POST['nama_belakang'];
    $gender = $_POST['gender'];
    $alamat = $_POST['alamat'];
    $prodi = $_POST['prodi'];

    $update = mysqli_query($koneksi, "UPDATE mahasiswa SET nama_depan='$nama_depan', nama_belakang='$nama_belakang', gender='$gender',
    alamat='$alamat', prodi='$prodi' WHERE Id='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diubah!');
        window.location='index.php?page=show';
        </script>";
    }
}

<div class="container">
    <h2>Edit Data Mahasiswa</h2>

    <form method="POST">
        <label>Nama Depan</label>
        <input type="text" name="nama_depan" value="<?= htmlspecialchars($data['nama_depan']); ?>" required>
        <label>Nama Belakang</label>
        <input type="text" name="nama_belakang" value="<?= htmlspecialchars($data['nama_belakang']); ?>" required>
        <label>Gender</label>
        <select name="gender" required>
            <option value="L" <?= $data['gender']=='L'?'selected':''; ?>>Laki-laki</option>
            <option value="P" <?= $data['gender']=='P'?'selected':''; ?>>Perempuan</option>
        </select>
        <label>Alamat</label>
        <input type="text" name="alamat" value="<?= htmlspecialchars($data['alamat']); ?>" required>
        <label>Prodi</label>
        <input type="text" name="prodi" value="<?= htmlspecialchars($data['prodi']); ?>" required>

        <button type="submit" name="simpan">Simpan perubahan</button>
    </form>
</div>