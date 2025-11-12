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
$id = $_POST['id'];
$yeni_durum = $_POST['yeni_durum'];

// Gelen durumun bizim ENUM listemizde olduğundan emin olalım (Güvenlik)
$gecerli_durumlar = ['onaylandi', 'reddedildi', 'islemde'];
if (empty($id) || !in_array($yeni_durum, $gecerli_durumlar)) {
    header('Location: ../admin/dilekce-yonetimi/index.php?status=hata');
    exit;
}

// 5. Veritabanını Güncelle
try {
    $stmt = $db->prepare("UPDATE dilekceler_raporlar SET durum = ? WHERE id = ?");
    $stmt->execute([$yeni_durum, $id]);

    // 6. Başarılı! Dilekçe listesine geri dön.
    header('Location: ../admin/dilekce-yonetimi/index.php?status=updated');
    exit;

} catch (PDOException $e) {
    // Hata
    header('Location: ../admin/dilekce-yonetimi/index.php?status=error');
    exit;
}
?>