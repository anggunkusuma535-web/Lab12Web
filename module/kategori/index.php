
<?php

echo "<h2>Daftar Kategori</h2>";

$kategori = $db->getAllKategori();

echo '<a href="/lab10_php_oop/kategori/tambah">
      Tambah Kategori</a>';

echo "<ul>";

foreach ($kategori as $item) {

    $id = (int)$item["id"];

    echo "<li>";

    echo htmlspecialchars($item["nama_kategori"]);

    echo ' - <a href="/lab10_php_oop/kategori/ubah?id=' .
         $id . '">Ubah</a>';

    echo "</li>";
}

echo "</ul>";

?>
