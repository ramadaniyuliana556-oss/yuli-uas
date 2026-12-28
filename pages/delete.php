<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE Id='$id'");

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