
<?php

class Auth
{
    // Memeriksa apakah pengguna sudah login
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    // Mengambil data pengguna yang sedang login
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    // Membatasi akses halaman untuk pengguna yang belum login
    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /lab10_php_oop/auth/login");
            exit;
        }
    }

    // Memeriksa hak akses berdasarkan role
    public static function requireRole($role)
    {
        self::requireLogin();

        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}

?>
