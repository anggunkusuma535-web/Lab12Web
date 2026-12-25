
<?php

require_once __DIR__ . '/../../class/Form.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama_kategori"] ?? "");

    if ($nama === "") {

        $pesan = "Nama kategori wajib diisi.";

    } elseif ($db->insertKategori($nama)) {

        $pesan = "Kategori berhasil ditambahkan.";

    } else {

        $pesan = "Kategori gagal ditambahkan.";

    }
}

$form = new Form("", "Simpan Kategori");

$form->addField(
    "nama_kategori",
    "Nama Kategori",
    "text",
    [],
    true
);

?>

<h2>Tambah Kategori</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<?php $form->displayForm(); ?>
