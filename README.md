# PRAKTIKUM 12 — INTEGRASI API DAN WEB DINAMIS

## 1. Identitas Praktikum

- Nama: Anggun Kusuma Wardani
- NIM: 312510045
- Mata Kuliah: Pemrograman Web
- Program Studi: S1 Teknik Informatika
- Praktikum: 12
- Topik: Integrasi API, REST API, JSON, HTTP Method, dan Fetch/AJAX

Praktikum ini merupakan pengembangan lanjutan dari project Praktikum 10 dan Praktikum 11. Pengerjaan dilakukan pada project yang sama dengan menambahkan fitur komunikasi data menggunakan REST API dan Fetch/AJAX.

## 2. Tujuan Praktikum

Berdasarkan Modul Praktikum 12, tujuan praktikum ini adalah:

1. Memahami konsep API, REST, endpoint, request, response, dan JSON.
2. Mengidentifikasi HTTP method GET, POST, PUT/PATCH, dan DELETE.
3. Membangun endpoint API sederhana pada project PHP modular.
4. Menghasilkan respons JSON dengan status HTTP yang sesuai.
5. Mengakses API menggunakan Fetch dan mengolah respons JSON.
6. Mengirim data dari browser ke server menggunakan Fetch.
7. Menerapkan validasi dan autentikasi pada endpoint yang memerlukan akses.

## 3. Struktur Folder

File praktikum disusun dengan struktur project sebagai berikut:

```text
Lab11Web/
├── api/
│   └── artikel.php
├── assets/
│   └── js/
│       └── artikel-api.js
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── ...
├── module/
│   ├── artikel/
│   │   └── api-demo.php
│   ├── auth/
│   ├── dashboard/
│   ├── kategori/
│   └── user/
├── template/
├── screenshot/
│   ├── 47.png
│   ├── 48.png
│   ├── 49.png
│   ├── 50.png
│   ├── 51.png
│   ├── 52.png
│   ├── 53.png
│   ├── 54.png
│   ├── 55.png
│   ├── 56.png
│   ├── 57.png
│   ├── 58.png
│   ├── 58.png
│   ├── 60.png
│   ├── 61.png
│   ├── 62.png
│   ├── 63.png
│   ├── 64.png
│   ├── 65.png
│   ├── 66.png
│   ├── 67.png
│   ├── 68.png
│   ├── 69.png
│   ├── 70.png
│   ├── 71.png
│   ├── 72.png
│   └── 73.png
├── config.php
├── index.php
├── .htaccess
└── README.md
```

**Penjelasan:**

- `api/artikel.php` digunakan sebagai endpoint untuk menerima request dan memberikan respons JSON.
- `assets/js/artikel-api.js` berisi kode JavaScript untuk mengambil dan mengirim data menggunakan Fetch API.
- `module/artikel/api-demo.php` merupakan halaman untuk menampilkan data artikel dan formulir penambahan artikel.
- `class/Database.php` digunakan untuk mengelola koneksi dan operasi database.
- `class/Auth.php` digunakan untuk membantu proses autentikasi pengguna.
- `screenshot/` digunakan untuk menyimpan dokumentasi hasil pengerjaan praktikum.

## 4. Memahami Konsep API, REST, dan JSON

### Penjelasan

API (Application Programming Interface) merupakan antarmuka yang memungkinkan dua aplikasi atau bagian sistem saling berkomunikasi.

REST API merupakan gaya perancangan API yang memanfaatkan HTTP untuk mengakses dan mengelola resource.

Endpoint adalah alamat yang digunakan client untuk mengirim request kepada server. Pada praktikum ini, endpoint yang digunakan adalah:

```text
http://localhost/Lab12Web/api/artikel.php
```

JSON (JavaScript Object Notation) merupakan format pertukaran data berbentuk teks yang mudah dibaca dan diproses oleh JavaScript maupun PHP.

### HTTP Method

| Method | Fungsi |
|---|---|
| GET | Mengambil data artikel |
| POST | Menambahkan artikel baru |
| PUT | Memperbarui seluruh data artikel |
| PATCH | Memperbarui sebagian data artikel |
| DELETE | Menghapus artikel |

## 5. Membuat Endpoint API Artikel

### Langkah Pengerjaan

1. Buka folder project `Lab12Web` melalui Visual Studio Code.
2. Buat folder bernama `api` jika belum tersedia.
3. Buat file `artikel.php` di dalam folder tersebut.
4. Hubungkan file dengan class Database.
5. Tambahkan kode untuk mengatur respons JSON dan HTTP method.

### Kode Program

File: `api/artikel.php`

```php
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
```

### Penjelasan

File `artikel.php` berfungsi sebagai endpoint API untuk mengelola data artikel. Method GET digunakan untuk mengambil data, POST untuk menambahkan data, PUT dan PATCH untuk memperbarui data, sedangkan DELETE untuk menghapus data.

Fungsi `responseJSON()` digunakan untuk mengatur status HTTP dan mengirimkan data dalam format JSON. Pemeriksaan session dilakukan agar operasi perubahan data hanya dapat dilakukan oleh pengguna yang sudah login.

**Catatan keamanan:** Implementasi ini memeriksa autentikasi session, tetapi belum menerapkan perlindungan CSRF. Perlindungan CSRF tetap perlu dipertimbangkan untuk request yang menggunakan cookie session.

### Screenshot

Simpan screenshot endpoint API yang menampilkan respons JSON:

` ![screenshot 54](screenshot/54.png)`
` ![screenshot 55](screenshot/55.png)`
` ![screenshot 56](screenshot/56.png)`
` ![screenshot 57](screenshot/57.png)`
` ![screenshot 58](screenshot/58.png)`
` ![screenshot 59](screenshot/59.png)`

## 6. Mengambil Data Artikel Menggunakan Fetch

### Langkah Pengerjaan

1. Buka folder `assets/js`.
2. Buat file bernama `artikel-api.js`.
3. Tambahkan fungsi untuk mengambil data artikel dari endpoint.
4. Gunakan Fetch API untuk mengirim request GET.
5. Tampilkan data artikel pada halaman browser.

### Kode Program

File: `assets/js/artikel-api.js`

```javascript
// Mengambil dan menampilkan artikel dari API
async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/Lab11Web/api/artikel.php');

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;

            item.append(judul, isi);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }

    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}


// Mengirim artikel menggunakan Fetch POST
function setupFormArtikel() {
    const form = document.getElementById('form-artikel');

    if (!form) return;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };

        const pesan = document.getElementById('pesan-api');

        pesan.textContent = 'Mengirim data...';

        try {
            const response = await fetch('/Lab11Web/api/artikel.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || `HTTP ${response.status}`
                );
            }

            pesan.textContent = result.message;

            form.reset();

            await loadArtikel();

        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
            console.error(error);
        }
    });
}


// Menjalankan fungsi setelah halaman selesai dimuat
document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();
    setupFormArtikel();
});
```

### Penjelasan

Fungsi `loadArtikel()` digunakan untuk mengambil data dari endpoint API menggunakan Fetch. Respons diperiksa melalui `response.ok`, kemudian diubah menjadi objek JavaScript menggunakan `response.json()`.

Data artikel ditampilkan menggunakan elemen HTML yang dibuat melalui JavaScript. Properti `textContent` digunakan untuk menampilkan isi artikel sebagai teks.

Fungsi `setupFormArtikel()` digunakan untuk menangani formulir penambahan artikel. Data dikirim menggunakan method POST tanpa memuat ulang halaman.

### Screenshot

Simpan screenshot hasil pengambilan data artikel sebagai:

` ![screenshot 63](screenshot/63.png)`
` ![screenshot 65](screenshot/65.png)`

## 7. Membuat Halaman Demo API

### Langkah Pengerjaan

1. Buka folder `module/artikel`.
2. Buat file `api-demo.php`.
3. Tambahkan elemen untuk menampilkan daftar artikel.
4. Buat formulir untuk menambahkan artikel.
5. Hubungkan halaman dengan file JavaScript.

### Kode Program

File: `module/artikel/api-demo.php`

```php
<h2>Daftar Artikel dari API</h2>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<hr>

<h2>Tambah Artikel</h2>

<form id="form-artikel">
    <label for="judul">Judul Artikel</label>
    <br>
    <input type="text" id="judul" required>
    <br><br>

    <label for="isi">Isi Artikel</label>
    <br>
    <textarea id="isi" required></textarea>
    <br><br>

    <button type="submit">Simpan Artikel</button>
</form>

<p id="pesan-api" aria-live="polite"></p>

<script src="/Lab11Web/assets/js/artikel-api.js" defer></script>
```

### Penjelasan

Halaman demo API digunakan untuk menampilkan daftar artikel yang diperoleh dari endpoint dan menyediakan formulir untuk menambahkan artikel baru.

Elemen `daftar-artikel` menjadi tempat menampilkan data, sedangkan `form-artikel` digunakan untuk mengirim data artikel. File JavaScript dihubungkan agar proses pengambilan dan pengiriman data dapat dilakukan tanpa reload halaman.

### Screenshot

Simpan screenshot halaman demo API:

` ![screenshot 51](screenshot/51.png)`
` ![screenshot 52](screenshot/52.png)`

## 8. Menguji Endpoint API

### Langkah Pengerjaan

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Buka browser.
3. Akses alamat endpoint:

```text
http://localhost/Lab12Web/api/artikel.php
```

4. Periksa apakah data artikel ditampilkan dalam format JSON.
5. Buka halaman demo:

```text
http://localhost/Lab12Web/index.php/artikel/api-demo
```

6. Periksa apakah daftar artikel berhasil ditampilkan.

### Penjelasan

Pengujian endpoint dilakukan untuk memastikan server dapat menerima request dan memberikan respons sesuai format JSON. Pengujian halaman demo dilakukan untuk memastikan JavaScript berhasil mengambil data dari API dan menampilkannya pada halaman.

### Screenshot

` ![screenshot 63](screenshot/63.png)`
` ![screenshot 64](screenshot/64.png)`
` ![screenshot 65](screenshot/65.png)`

## 9. Mengirim Data Artikel Menggunakan POST

### Langkah Pengerjaan

1. Buka halaman demo API.
2. Pastikan pengguna sudah login.
3. Isi kolom Judul Artikel.
4. Isi kolom Isi Artikel.
5. Klik tombol Simpan Artikel.
6. Periksa pesan respons pada halaman.
7. Periksa apakah artikel baru muncul pada daftar artikel.

### Penjelasan

Method POST digunakan untuk mengirim data baru dari browser menuju server. Data dikirim dalam format JSON menggunakan `JSON.stringify()`.

Pada endpoint, data diterima melalui `php://input`, kemudian diubah menjadi array PHP menggunakan `json_decode()`. Server memeriksa session pengguna dan memastikan judul serta isi artikel tidak kosong sebelum menyimpan data.

Status HTTP yang diharapkan ketika berhasil adalah `201 Created`.

### Screenshot

` ![screenshot 52](screenshot/52.png)`
` ![screenshot 53](screenshot/53.png)`
` ![screenshot 67](screenshot/67.png)`

## 10. Pengujian PUT, PATCH, dan DELETE

### Langkah Pengerjaan

1. Siapkan data artikel yang akan diuji.
2. Gunakan request PUT untuk memperbarui seluruh informasi artikel.
3. Gunakan request PATCH untuk memperbarui sebagian informasi artikel.
4. Gunakan request DELETE untuk menghapus artikel.
5. Sertakan ID artikel pada URL request, misalnya:

```text
http://localhost/Lab11Web/api/artikel.php?id=1
```

6. Periksa respons JSON dari server.
7. Periksa perubahan data melalui phpMyAdmin.

### Penjelasan

PUT digunakan untuk memperbarui seluruh informasi artikel, sedangkan PATCH digunakan untuk memperbarui sebagian informasi. DELETE digunakan untuk menghapus artikel berdasarkan ID.

Ketiga method tersebut memerlukan autentikasi pengguna. Server juga memeriksa ID artikel agar operasi hanya dilakukan terhadap data yang tersedia.

### Screenshot

- `![screenshot 54](screenshot/54.png)` — Pengujian PUT.
- `![screenshot 56](screenshot/56.png)` — Pengujian PATCH.
- `![screenshot 58](screenshot/58.png)` — Pengujian DELETE.

## 11. Pengujian Network dan Database

### Langkah Pengerjaan

1. Buka halaman demo API di browser.
2. Tekan tombol F12 untuk membuka Developer Tools.
3. Pilih tab Network.
4. Lakukan proses mengambil atau menambahkan artikel.
5. Pilih request `artikel.php`.
6. Periksa Request Method, Status Code, Payload, dan Response.
7. Buka phpMyAdmin.
8. Pilih database dan tabel artikel.
9. Periksa apakah data yang dikirim sudah tersimpan.

### Penjelasan

Tab Network digunakan untuk melihat komunikasi antara browser dan server. Melalui tab ini, request dan response dapat diperiksa, termasuk method HTTP, status, serta data yang dikirim.

phpMyAdmin digunakan untuk memeriksa perubahan data secara langsung pada database.

### Screenshot

- `![screenshot 71](screenshot/71.png)`
- `![screenshot 62](screenshot/62.png)` — Data artikel pada phpMyAdmin.

## 12. Pengujian Validasi dan Autentikasi

### Langkah Pengerjaan

1. Coba kirim artikel dengan kolom judul kosong.
2. Coba kirim artikel dengan kolom isi kosong.
3. Pastikan server menolak data yang tidak lengkap.
4. Logout dari aplikasi.
5. Coba lakukan request POST kembali.
6. Periksa respons dari server.

### Penjelasan

Validasi server digunakan untuk memastikan data yang diterima sesuai dengan ketentuan. Walaupun formulir menggunakan atribut `required`, pemeriksaan tetap dilakukan di sisi server karena validasi browser dapat dilewati.

Endpoint POST juga memeriksa session. Jika pengguna belum login, server memberikan status `401 Unauthorized` dalam format JSON.

### Screenshot

-`![screenshot 66](screenshot/66.png)` — Pengujian input tidak valid.
-`![screenshot 60](screenshot/60.png)` — Pengujian POST tanpa login.

## 13. Jawaban Pertanyaan dan Tugas Modul

### Pertanyaan 1 — Apa perbedaan API dan REST API?

API merupakan antarmuka yang memungkinkan dua aplikasi atau sistem saling berkomunikasi. REST API merupakan salah satu gaya perancangan API yang menggunakan prinsip REST dan protokol HTTP untuk mengakses resource.

### Pertanyaan 2 — Apa fungsi endpoint?

Endpoint merupakan alamat yang digunakan client untuk mengakses resource atau layanan pada server. Endpoint menjadi tujuan pengiriman request dari client.

### Pertanyaan 3 — Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.

- GET digunakan untuk mengambil atau membaca data.
- POST digunakan untuk membuat atau menambahkan data baru.
- PUT digunakan untuk memperbarui seluruh data.
- PATCH digunakan untuk memperbarui sebagian data.
- DELETE digunakan untuk menghapus data.

### Pertanyaan 4 — Mengapa API sering menggunakan JSON?

JSON sering digunakan karena memiliki struktur sederhana, mudah dibaca manusia, ringan, dan dapat diproses oleh berbagai bahasa pemrograman. JSON juga cocok digunakan untuk pertukaran data antara frontend dan backend.

### Pertanyaan 5 — Apa perbedaan request body JSON dengan form-urlencoded?

JSON mengirimkan data dalam format objek JSON dengan struktur key dan value. Sementara itu, form-urlencoded mengirimkan data dalam format pasangan key dan value yang dikodekan menggunakan aturan URL encoding.

### Pertanyaan 6 — Mengapa response.ok perlu diperiksa sebelum memproses Fetch?

`response.ok` digunakan untuk mengetahui apakah respons HTTP berada pada rentang status berhasil. Pemeriksaan ini membantu program menangani respons gagal, misalnya status 400, 401, atau 500, sebelum melanjutkan pemrosesan data.

### Pertanyaan 7 — Apa fungsi JSON.stringify() dan response.json()?

`JSON.stringify()` digunakan untuk mengubah objek JavaScript menjadi teks JSON agar dapat dikirim ke server.

`response.json()` digunakan untuk membaca respons server dan mengubah JSON menjadi objek JavaScript.

### Pertanyaan 8 — Mengapa POST harus divalidasi di server?

POST harus divalidasi di server karena data dari browser dapat dimanipulasi atau dikirim tanpa melalui formulir. Validasi server membantu mencegah data kosong, tidak sesuai, atau berbahaya masuk ke database.

### Pertanyaan 9 — Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?

Karena browser dapat mengirim cookie session secara otomatis pada request. Serangan CSRF dapat memanfaatkan kondisi tersebut untuk mengirim request yang tidak diinginkan atas nama pengguna yang sedang login. Oleh karena itu, request perubahan data perlu mendapatkan perlindungan CSRF yang sesuai.

### Pertanyaan 10 — Apa perbedaan status 401, 403, 404, dan 500?

- **401 Unauthorized:** pengguna belum terautentikasi atau belum login.
- **403 Forbidden:** pengguna sudah dikenali, tetapi tidak memiliki izin untuk mengakses resource.
- **404 Not Found:** resource atau data yang diminta tidak ditemukan.
- **500 Internal Server Error:** terjadi kesalahan pada server ketika memproses request.

## 15. Kesimpulan

Melalui Praktikum 12 tentang Integrasi API dan Web Dinamis, saya mempelajari cara menghubungkan frontend dan backend menggunakan REST API, JSON, HTTP method, serta Fetch/AJAX.

Saya mempelajari pembuatan endpoint API untuk mengambil dan mengirim data artikel. Method GET digunakan untuk membaca data, POST untuk menambahkan data, PUT dan PATCH untuk memperbarui data, serta DELETE untuk menghapus data.

Selain itu, saya memahami cara menggunakan Fetch API untuk mengambil respons JSON dan menampilkan data pada halaman tanpa memuat ulang seluruh halaman. Praktikum ini juga memberikan pemahaman mengenai validasi input, autentikasi session, status HTTP, dan pentingnya pengujian menggunakan Developer Tools serta phpMyAdmin.

Dengan demikian, saya dapat memahami bagaimana komunikasi antara frontend dan backend dilakukan secara dinamis menggunakan API pada aplikasi web berbasis PHP.
