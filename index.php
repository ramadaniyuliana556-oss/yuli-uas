<?php
include 'koneksi.php';

$page = isset($_GET['page']) ? $_GET['page']: 'home';
$halaman_allowed = array('home', 'tentang', 'kontak', 'show', 'edit', 'tambah', 'delete');
$is_valid_page =in_array($page, $halaman_allowed, true) && file_exists("pages/$page.php");

$litles = array(
    'home' => 'beranda',
    'tentang' => 'tentang',
    'kontak' => 'kontak',
    'show' => 'show',
    'edit' => 'edit',
    'tambah' => 'tambah',
    'delete' => 'delete',
);

if (!$is_valid_page) {
    http_response_code(404);
    $content_file ='pages/404.php';
    $page_title = 'halaman tidak ditemuakan';
} else {
    $content_file = "pages/$page.php";
    $page_title = $litles[$page];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
        <div class="brand-icon">🎓</div>
        <div class="nav-brand">
        <h1>Sistem Informasi Data Mahasiswa</h1>
    </div>
    <nav>
        <a href="index.php?page=home">🏡Home</a>
        <a href="index.php?page=show">📋Data Mahasiswa</a>
        <a href="index.php?page=tambah">➕Tambah Data</a>
        <a href="index.php?page=tentang">ℹ️Tentang</a>
    </nav>
</header>

<main>
    <?php include $content_file; ?>
</main>

<footer>
    <p>&copy; 2026 Sistem Informasi Data Mahasiswa</p>
</footer>
    
</body>
</html>