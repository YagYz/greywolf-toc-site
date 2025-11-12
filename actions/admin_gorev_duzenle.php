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

// 4. Form Verilerini Al (GİZLİ ID DAHİL)
$id = $_POST['id'];
$gorev_adi = $_POST['gorev_adi'];
$gorev_tarihi = $_POST['gorev_tarihi'];
$kapak_fotografi_url = $_POST['kapak_fotografi_url'];
$kisa_aciklama = $_POST['kisa_aciklama'];
$uzun_aciklama = $_POST['uzun_aciklama'];
$intel_bilgileri = $_POST['intel_bilgileri'];

// Gerekli alanlar boş mu?
if (empty(trim($id)) || empty(trim($gorev_adi)) || empty(trim($gorev_tarihi))) {
    header('Location: ../admin/gorev-yonetimi/gorev-duzenle.php?id=' . $id . '&status=empty');
    exit;
}

// 5. Veritabanını Güncelle
$sql = "UPDATE gorevler SET 
            gorev_adi = ?, 
            gorev_tarihi = ?, 
            kapak_fotografi_url = ?, 
            kisa_aciklama = ?, 
            uzun_aciklama = ?, 
            intel_bilgileri = ?
        WHERE 
            id = ?";

try {
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $gorev_adi,
        $gorev_tarihi,
        $kapak_fotografi_url,
        $kisa_aciklama,
        $uzun_aciklama,
        $intel_bilgileri,
        $id // WHERE id = ? için son parametre
    ]);

    // 6. Başarılı! Görev listesine geri dön.
    header('Location: ../admin/gorev-yonetimi/index.php?status=success');
    exit;

} catch (PDOException $e) {
    // Hata
    // error_log($e->getMessage());
    header('Location: ../admin/gorev-yonetimi/gorev-duzenle.php?id=' . $id . '&status=error');
    exit;
}
?>