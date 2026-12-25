
<?php

require_once __DIR__ . '/../../class/Form.php';

$id = (int)($_GET["id"] ?? 0);

$user = $db->getUserById($id);

if (!$user) {
    echo "Data user tidak ditemukan.";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama dan email harus diisi dengan benar.";

    } else {

        if ($db->updateUser($id, $nama, $email)) {
            $pesan = "Data berhasil diperbarui.";

            $user = $db->getUserById($id);
        } else {
            $pesan = "Data gagal diperbarui.";
        }
    }
}

$form = new Form("", "Update Data");

$form->addField(
    "nama",
    "Nama Lengkap",
    "text",
    [],
    true,
    $user["nama"]
);

$form->addField(
    "email",
    "Email",
    "text",
    [],
    true,
    $user["email"]
);

?>

<h2>Ubah Data User</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<?php $form->displayForm(); ?>

<a href="/lab10_php_oop/user/index">Kembali</a>
