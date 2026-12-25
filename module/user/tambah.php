
<?php

require_once __DIR__ . '/../../class/Form.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama wajib diisi dan email harus valid.";

    } else {

        try {

            if ($db->insertUser($nama, $email)) {
                $pesan = "Data berhasil disimpan.";
            } else {
                $pesan = "Data gagal disimpan.";
            }

        } catch (Throwable $e) {

            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";

        }
    }
}

$form = new Form("", "Simpan User");

$form->addField("nama", "Nama Lengkap", "text", [], true);

$form->addField("email", "Email", "text", [], true);

?>

<h2>Tambah Data User</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<?php $form->displayForm(); ?>

<a href="/lab10_php_oop/user/index">Kembali</a>
