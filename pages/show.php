<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ");
if (!$query) {
    die("query gagal:" . mysqli_error($koneksi));
}
?>

<div class="container">
    <div class="judul-data">
        <h2>Data Mahasiswa</h2>
        <a href="index.php?page=tambah" class="btn-tambah"><i class="fa-solid fa-plus"></i>+Tambah Datass</a>
    </div>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Depan</th>
                <th>Nama Belakang</th>
                <th>Gender</th>
                <th>Alamat</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <thead>
            <?php
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) {
                echo "<prev>";
                print_r($data);
                echo "</prev>";
                ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['nama_depan']); ?></td>
                    <td><?= htmlspecialchars($data['nama_belakang']); ?></td>
                    <td><?= htmlspecialchars($data['gender']); ?></td>
                    <td><?= htmlspecialchars($data['Alamat']); ?></td>
                    <td><?= htmlspecialchars($data['prodi']); ?></td>
                    <td>s
                        <a href="index.php?page=edit&id=<?= $data['Id']; ?>" class="btn-edit"> <i class="fas fa-pen"></i>🖉Edit</a>
                        <a href="index.php?page=delete&id=<?= $data['Id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini')"><i class="fas fa-trash"></i>🗑Delete</a>
                    </td>
                </tr>
                <?php
            }
            ?>
        </thead>
    </table>
</div>