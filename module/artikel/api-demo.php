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