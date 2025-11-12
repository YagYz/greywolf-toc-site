<?php
// 1. Session ve DB
require_once '../includes/session_manager.php';
require_once '../includes/db_baglanti.php';

// 2. ADMİN GÜVENLİK KONTROLÜ
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/login/');
    exit;
}

// 3. POST Kontrolü
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: /armapanel/admin/');
    exit;
}

// 4. Form Verilerini Al
$gorev_adi = $_POST['gorev_adi'];
$gorev_tarihi = $_POST['gorev_tarihi']; // Bu '2025-11-15T21:00' formatında gelir
$kapak_fotografi_url = $_POST['kapak_fotografi_url'];
$kisa_aciklama = $_POST['kisa_aciklama'];
$uzun_aciklama = $_POST['uzun_aciklama'];
$intel_bilgileri = $_POST['intel_bilgileri'];

// Gerekli alanlar boş mu? (Basit kontrol)
if (empty(trim($gorev_adi)) || empty(trim($gorev_tarihi)) || empty(trim($kisa_aciklama))) {
    header('Location: ../admin/gorev-yonetimi/gorev-ekle.php?status=empty');
    exit;
}

// 5. Veritabanına Ekle
$sql = "INSERT INTO gorevler 
            (gorev_adi, gorev_tarihi, kapak_fotografi_url, kisa_aciklama, uzun_aciklama, intel_bilgileri) 
        VALUES 
            (?, ?, ?, ?, ?, ?)";

try {
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $gorev_adi,
        $gorev_tarihi,
        $kapak_fotografi_url,
        $kisa_aciklama,
        $uzun_aciklama,
        $intel_bilgileri
    ]);

    // 6. Başarılı! Görev listesine geri dön.
    header('Location: ../admin/gorev-yonetimi/index.php?status=success');
    exit;

} catch (PDOException $e) {
    // Hata
    // error_log($e->getMessage()); // Hata loglaması
    header('Location: ../admin/gorev-yonetimi/gorev-ekle.php?status=error');
    exit;
}
?>