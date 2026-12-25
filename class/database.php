
<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException(
                "Koneksi database gagal."
            );
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Membaca seluruh data user
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan data user
    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);

        return $stmt->execute();
    }

    // Menghapus data user
    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

// Mengambil satu data berdasarkan ID
public function getUserById($id)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email FROM users WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

// Mengubah data user
public function updateUser($id, $nama, $email)
{
    $stmt = $this->conn->prepare(
        "UPDATE users SET nama = ?, email = ? WHERE id = ?"
    );

    $stmt->bind_param("ssi", $nama, $email, $id);

    return $stmt->execute();
}

    // Menutup koneksi
    public function close()
    {
        $this->conn->close();
 
       }

// Mengambil seluruh data artikel
public function getAllArtikel()
{
    $result = $this->conn->query(
        "SELECT * FROM artikel ORDER BY id DESC"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}

// Mengambil satu artikel berdasarkan ID
public function getArtikelById($id)
{
    $stmt = $this->conn->prepare(
        "SELECT * FROM artikel WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

// Menambahkan artikel
public function insertArtikel($judul, $kategori, $status, $isi)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO artikel (judul, kategori, status, isi)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $judul,
        $kategori,
        $status,
        $isi
    );

    return $stmt->execute();
}

// Mengubah artikel
public function updateArtikel($id, $judul, $kategori, $status, $isi)
{
    $stmt = $this->conn->prepare(
        "UPDATE artikel
         SET judul = ?, kategori = ?, status = ?, isi = ?
         WHERE id = ?"
    );

    $stmt->bind_param(
        "ssssi",
        $judul,
        $kategori,
        $status,
        $isi,
        $id
    );

    return $stmt->execute();
}

// Menghapus artikel
public function deleteArtikel($id)
{
    $stmt = $this->conn->prepare(
        "DELETE FROM artikel WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    return $stmt->execute();
}


public function getAllKategori()
{
    $result = $this->conn->query(
        "SELECT * FROM kategori ORDER BY id DESC"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}

public function insertKategori($nama)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO kategori (nama_kategori) VALUES (?)"
    );

    $stmt->bind_param("s", $nama);

    return $stmt->execute();
}

public function getKategoriById($id)
{
    $stmt = $this->conn->prepare(
        "SELECT * FROM kategori WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

public function updateKategori($id, $nama)
{
    $stmt = $this->conn->prepare(
        "UPDATE kategori SET nama_kategori = ? WHERE id = ?"
    );

    $stmt->bind_param("si", $nama, $id);

    return $stmt->execute();
}

// Mencari pengguna berdasarkan email
public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users
         WHERE email = ?
         LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc() ?: null;
}

// Mendaftarkan pengguna baru
public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";

    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $nama,
        $email,
        $passwordHash,
        $role
    );

    return $stmt->execute();
}
}

?>
