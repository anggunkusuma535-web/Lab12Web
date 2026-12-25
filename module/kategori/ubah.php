
<?php

require_once __DIR__ . '/../../class/Form.php';

$id = (int)($_GET["id"] ?? 0);

$data = $db->getKategoriById($id);

if (!$data) {
    echo "Kategori tidak ditemukan.";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama_kategori"] ?? "");

    if ($nama === "") {

        $pesan = "Nama kategori wajib diisi.";

    } elseif ($db->updateKategori($id, $nama)) {

        $pesan = "Kategori berhasil diubah.";
        $data = $db->getKategoriById($id);

    } else {

        $pesan = "Kategori gagal diubah.";

    }
}

$form = new Form("", "Update Kategori");

$form->addField(
    "nama_kategori",
    "Nama Kategori",
    "text",
    [],
    true,
    $data["nama_kategori"]
);

?>

<h2>Ubah Kategori</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<?php $form->displayForm(); ?>
