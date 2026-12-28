<?php
include "koneksi.php";

if (isset($_GET['Id'])) {
    $id = $_GET['Id'];

    $query = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");

    if ($query) {
        header("Location: index.php?page=show");
        exit; 
   } else {
    echo "Data gagal dihapus!";
   } 
   } else {
    echo "ID data tidak ditemukan!";
   }
?>