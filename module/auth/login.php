
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Mengambil data dari form
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {

        // Membuat objek Database
        $db = new Database();

        // Mencari pengguna berdasarkan email
        $user = $db->findUserByEmail($email);

        // Memeriksa email dan password
        if ($user && password_verify($password, $user["password_hash"])) {

            // Mengganti session ID setelah login
            session_regenerate_id(true);

            // Menyimpan informasi pengguna ke session
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];

            // Mengarahkan pengguna ke dashboard
            header("Location: /Lab11Web/index.php/dashboard/index");
        } else {

            $pesan = "Email atau password tidak sesuai.";

        }

    } catch (Throwable $e) {

        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";

    }
}
?>

<h2>Login Pengguna</h2>

<p>
    <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
</p>

<form method="post">

    <label>Email</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>

</form>

<p>
    <<a href="/Lab11Web/index.php/auth/register">
        Belum punya akun? Registrasi
    </a>
</p>
