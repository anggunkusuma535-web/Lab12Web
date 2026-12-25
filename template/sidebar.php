
<nav>
    <h3>Menu Navigasi</h3>

    <ul>
        <?php if (Auth::check()): ?>

            <li>
                <a href="/lab10_php_oop/dashboard/index">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="/lab10_php_oop/user/index">
                    Data User
                </a>
            </li>

            <li>
                <a href="/lab10_php_oop/user/tambah">
                    Tambah User
                </a>
            </li>

            <li>
                <a href="/lab10_php_oop/kategori/index">
                    Data Kategori
                </a>
            </li>

            <li>
                <a href="/lab10_php_oop/kategori/tambah">
                    Tambah Kategori
                </a>
            </li>

            <li>
                <a href="/lab10_php_oop/auth/logout">
                    Logout
                </a>
            </li>

        <?php else: ?>

            <li>
                <a href="/lab10_php_oop/auth/login">
                    Login
                </a>
            </li>

            <li>
                <a href="/lab10_php_oop/auth/register">
                    Registrasi
                </a>
            </li>

        <?php endif; ?>
    </ul>
</nav>
