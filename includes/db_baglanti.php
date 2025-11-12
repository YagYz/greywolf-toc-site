<?php
// Veritabanı bağlantı bilgileri
$host = 'localhost'; // Genellikle 'localhost'
$dbname = 'havaarma'; // Veritabanı adın
$user = 'root'; // Veritabanı kullanıcı adın
$pass = ''; // Veritabanı şifren

// PDO ile güvenli bağlantı
try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    // Hata modunu ayarla
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // SQL sorgularından dönen sonuçların varsayılan olarak nesne olmasını sağla
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Bağlantı hatası olursa, güvenli bir mesaj göster
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>