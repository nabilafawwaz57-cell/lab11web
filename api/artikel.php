<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();
    $method = $_SERVER['REQUEST_METHOD'];

    // GET: Mengambil semua artikel
    if ($method === 'GET') {
        $data = $db->getAllArticles();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Memastikan pengguna sudah login
    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    // Membaca data JSON
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    // POST: Menambahkan artikel
    if ($method === 'POST') {
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
            exit;
        }

        if ($db->insertArticle($judul, $isi)) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }
        exit;
    }

    // PUT: Mengubah artikel
    if ($method === 'PUT') {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if (!$id || $id < 1 || $judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID, judul, dan isi wajib diisi dengan benar'
            ]);
            exit;
        }

        if ($db->updateArticle($id, $judul, $isi)) {
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil diubah'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal mengubah artikel'
            ]);
        }
        exit;
    }

    // DELETE: Menghapus artikel
    if ($method === 'DELETE') {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID artikel tidak valid'
            ]);
            exit;
        }

        if ($db->deleteArticle($id)) {
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil dihapus'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus artikel'
            ]);
        }
        exit;
    }

    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
?>