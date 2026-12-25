<?php

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function responseJSON($status, $data)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = new Database();
    $method = $_SERVER['REQUEST_METHOD'];

    $allowedMethods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

    if (!in_array($method, $allowedMethods, true)) {
        responseJSON(405, [
            'success' => false,
            'message' => 'Method tidak diizinkan'
        ]);
    }

    // GET
    if ($method === 'GET') {
        responseJSON(200, [
            'success' => true,
            'data' => $db->getAllArtikel()
        ]);
    }

    // POST
    if ($method === 'POST') {
        if (!isset($_SESSION['user'])) {
            responseJSON(401, [
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            responseJSON(400, [
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
        }

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            responseJSON(400, [
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
        }

        $berhasil = $db->insertArtikel(
            $judul,
            'Umum',
            'draft',
            $isi
        );

        responseJSON($berhasil ? 201 : 500, [
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Artikel berhasil ditambahkan'
                : 'Gagal menyimpan artikel'
        ]);
    }

    // PUT, PATCH, DELETE wajib login
    if (!isset($_SESSION['user'])) {
        responseJSON(401, [
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        responseJSON(400, [
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
    }

    $artikel = $db->getArtikelById($id);

    if (!$artikel) {
        responseJSON(404, [
            'success' => false,
            'message' => 'Artikel tidak ditemukan'
        ]);
    }

    // PUT
    if ($method === 'PUT') {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            responseJSON(400, [
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
        }

        $judul = trim($input['judul'] ?? '');
        $kategori = trim($input['kategori'] ?? '');
        $status = trim($input['status'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $kategori === '' ||
            $status === '' || $isi === '') {
            responseJSON(400, [
                'success' => false,
                'message' => 'Semua kolom wajib diisi untuk PUT'
            ]);
        }

        $berhasil = $db->updateArtikel(
            $id, $judul, $kategori, $status, $isi
        );

        responseJSON($berhasil ? 200 : 500, [
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Artikel berhasil diperbarui'
                : 'Gagal memperbarui artikel'
        ]);
    }

    // PATCH
    if ($method === 'PATCH') {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            responseJSON(400, [
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
        }

        $judul = trim($input['judul'] ?? $artikel['judul']);
        $kategori = trim($input['kategori'] ?? $artikel['kategori']);
        $status = trim($input['status'] ?? $artikel['status']);
        $isi = trim($input['isi'] ?? $artikel['isi']);

        if ($judul === '' || $kategori === '' ||
            $status === '' || $isi === '') {
            responseJSON(400, [
                'success' => false,
                'message' => 'Data tidak boleh kosong'
            ]);
        }

        $berhasil = $db->updateArtikel(
            $id, $judul, $kategori, $status, $isi
        );

        responseJSON($berhasil ? 200 : 500, [
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Artikel berhasil diperbarui sebagian'
                : 'Gagal memperbarui artikel'
        ]);
    }

    // DELETE
    if ($method === 'DELETE') {
        $berhasil = $db->deleteArtikel($id);

        responseJSON($berhasil ? 200 : 500, [
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Artikel berhasil dihapus'
                : 'Gagal menghapus artikel'
        ]);
    }

} catch (Throwable $e) {
    error_log($e->getMessage());

    responseJSON(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}