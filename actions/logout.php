<?php
session_start(); // Session'ı başlat

// Tüm session değişkenlerini sil
session_unset();

// Session'ı yok et
session_destroy();

// Kullanıcıyı login sayfasına geri yönlendir
header('Location: ../login/');
exit;
?>