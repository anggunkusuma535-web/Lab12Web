
<?php
// Mengambil seluruh data user dari database
$users = $db->getAllUsers();
?>

<h2>Data User</h2>

<p>Berikut adalah daftar data user yang tersimpan di database.</p>

<a href="user/tambah">+ Tambah User</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($users)): ?>

            <?php foreach ($users as $user): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($user['id']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['nama']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['email']) ?>
                    </td>

                    <td>
                        <a href="user/ubah?id=<?= $user['id'] ?>">
                            Ubah
                        </a>

                        |

                        <a href="user/hapus?id=<?= $user['id'] ?>"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">
                    Belum ada data user.
                </td>
            </tr>

        <?php endif; ?>
    </tbody>
</table>
x