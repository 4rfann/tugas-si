<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Tentukan folder tujuan
    $target_dir = "tugas/";
    $nama_file = basename($_FILES["file_tugas"]["name"]);
    $target_file = $target_dir . $nama_file;

    // 2. Proses pemindahan file dari memori sementara ke folder tugas
    if (move_uploaded_file($_FILES["file_tugas"]["tmp_name"], $target_file)) {
        // Jika berhasil, muncul notifikasi dan balik ke halaman utama
        echo "<script>
                alert('File $nama_file berhasil disimpan di folder tugas!');
                window.location.href='index.html';
              </script>";
    } else {
        echo "Aduh, ada error pas upload file.";
    }
}
?>