<?php
// Ini wajib dipanggil di awal supaya PHP bisa mengakses data session yang sedang berjalan, tanpa ini session_unset() dan session_destroy() tidak akan tahu session mana yang harus dihapus
session_start();

// Menghapus semua variabel yang tersimpan di dalam $_SESSION (seperti 'username'), setelah ini $_SESSION akan menjadi array kosong []
session_unset();

// Menghancurkan session-nya sekalian dari server supaya session ID-nya benar-benar tidak bisa dipakai lagi, tanpa langkah ini session ID masih ada walau isinya sudah kosong
session_destroy();

// Setelah session bersih, lempar user kembali ke halaman login sehingga user tidak bisa mengakses halaman manapun yang butuh login
header("Location: index.php");
exit(); // Menghentikan eksekusi kode di bawahnya supaya redirect berjalan dengan benar
?>
