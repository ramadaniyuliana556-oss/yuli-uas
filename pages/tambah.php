<?php
if (!isset($koneksi)) {
    die("koneksi database belum tersedia");
}
if (isset($_POST['simpan'])) {
    $nama_depan = $_POST['nama_depan'];
    $nama_belakang = $_POST['nama_belakang'];
    $gender = $_POST['gender'];
    $alamat = $_POST['alamat'];
    $prodi = $_POST['prodi'];

    $query = mysqli_query($koneksi, "INSERT INTO mahasiswa (nama_depan, nama_belakang, gender, alamat,prodi) VALUES ('$nama_depan', '$nama_belakang', '$gender', '$alamat', '$prodi')");

    if ($query) {
        echo "<script>alert('data berhasil ditambahkan'); window.location='index.php?page=show';</script>";
    } else {
        echo "Data gagal ditambahkan:" . mysqli_error($koneksi);
    }
}
?>

<div class="container">
    <h2>Tambah Data Mahasiswa</h2>

    <form action="index.php?page=tambah" method="POST">
        <label>Nama Depan</label>
        <input type="text" name="nama_depan" required>
        <label>Nama Belakang</label>
        <input type="text" name="nama_belakang" required>
        <label>Gender</label>
        <select name="gender" required>
            <option value="">-- pilih gender --</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
        <label>Alamat</label>
        <textarea name="alamat" required></textarea>
        <label>Prodi</label>
        <input type="text" name="prodi" required>

        <button type="submit" name="simpan">Simpan Data</button>
    </form>
</div>