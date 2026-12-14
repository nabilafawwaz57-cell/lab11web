<?php

// Memulai session
session_start();

// Memanggil class
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

// Mengambil alamat halaman
$path = $_SERVER['PATH_INFO'] ?? '/artikel/index';

$segments = array_values(array_filter(
    explode('/', trim($path, '/'))
));

$module = $segments[0] ?? 'artikel';
$page = $segments[1] ?? 'index';

$routeKey = $module . '/' . $page;

// Daftar halaman yang tersedia
$routes = [
    'artikel/index' => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah' => __DIR__ . '/module/artikel/ubah.php',
    'artikel/api-demo' => __DIR__ . '/module/artikel/api-demo.php',

    'auth/register' => __DIR__ . '/module/auth/register.php',
    'auth/login' => __DIR__ . '/module/auth/login.php',
    'auth/logout' => __DIR__ . '/module/auth/logout.php',

    'dashboard/index' => __DIR__ . '/module/dashboard/index.php'
];

// Halaman yang wajib login
$protectedRoutes = [
    'dashboard/index',
    'artikel/tambah',
    'artikel/ubah'
];

// Memeriksa status login
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Memanggil template
require_once __DIR__ . '/template/header.php';
require_once __DIR__ . '/template/sidebar.php';

// Menampilkan halaman
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Memanggil footer
require_once __DIR__ . '/template/footer.php';

?>