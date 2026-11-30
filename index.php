<?php

$path = $_SERVER['PATH_INFO'] ?? '/';

$routes = [
    '/artikel/index' => __DIR__ . '/module/artikel/index.php',
    '/artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    '/artikel/ubah' => __DIR__ . '/module/artikel/ubah.php',
];

require_once __DIR__ . '/template/header.php';
require_once __DIR__ . '/template/sidebar.php';

if (isset($routes[$path])) {
    include $routes[$path];
} else {
    http_response_code(404);
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
    echo "<p>Halaman yang Anda cari tidak tersedia.</p>";
}

require_once __DIR__ . '/template/footer.php';

?>