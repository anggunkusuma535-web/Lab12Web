
<?php

// Memulai session
ob_start();
session_start();

// Memanggil file konfigurasi dan class
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Auth.php';

// Membuat objek Database
$db = new Database();

// Mengambil alamat halaman yang diminta
$route = isset($_SERVER['PATH_INFO'])
    ? trim($_SERVER['PATH_INFO'], '/')
    : 'user/index';

// Daftar halaman yang boleh diakses
$routes = [

    // Routing User
    'user/index'   => __DIR__ . '/module/user/index.php',
    'user/tambah'  => __DIR__ . '/module/user/tambah.php',
    'user/ubah'    => __DIR__ . '/module/user/ubah.php',
    'user/hapus'   => __DIR__ . '/module/user/hapus.php',

    // Routing Kategori
    'kategori/index'  => __DIR__ . '/module/kategori/index.php',
    'kategori/tambah' => __DIR__ . '/module/kategori/tambah.php',
    'kategori/ubah'   => __DIR__ . '/module/kategori/ubah.php',

    // Routing Autentikasi
    'auth/register' => __DIR__ . '/module/auth/register.php',
    'auth/login'    => __DIR__ . '/module/auth/login.php',
    'auth/logout'   => __DIR__ . '/module/auth/logout.php',

    // Routing Dashboard
    'dashboard/index' => __DIR__ . '/module/dashboard/index.php',

    // Routing Artikel API
'artikel/api-demo' => __DIR__ . '/module/artikel/api-demo.php',

    // Routing Admin
    'admin/kelola' => __DIR__ . '/module/admin/kelola.php'
];

// Halaman yang wajib login
$protectedRoutes = [
    'user/tambah',
    'user/ubah',
    'user/hapus',
    'kategori/tambah',
    'kategori/ubah',
    'dashboard/index'
];

// Memeriksa status login
if (in_array($route, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Memeriksa hak akses Admin
if ($route === 'admin/kelola') {
    Auth::requireRole('admin');
}

// Memanggil header
require_once __DIR__ . '/template/header.php';

// Memeriksa apakah halaman tersedia
if (isset($routes[$route])) {

    require $routes[$route];

} else {

    http_response_code(404);

    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
    echo "<p>Halaman yang kamu cari tidak tersedia.</p>";
}

// Memanggil footer
require_once __DIR__ . '/template/footer.php';

?>
