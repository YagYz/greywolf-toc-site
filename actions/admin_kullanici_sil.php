<?php
// 1. Session ve DB
require_once '../includes/session_manager.php';
require_once '../includes/db_baglanti.php';

// 2. ADMİN GÜVENLİK KONTROLÜ
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/login/');
    exit;
}

// 3. GET Kontrolü (Linkten geldiği için GET kullanıyoruz)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // ID yoksa veya sayı değilse
    header('Location: ../admin/kullanici-yonetimi/index.php?status=gecersiz_id');
    exit;
}

// 4. Verileri al
$id_to_delete = intval($_GET['id']);
$admin_id = $_SESSION['kullanici_id']; // O an giriş yapmış admin'in ID'si

// 5. GÜVENLİK KONTROLÜ (KENDİNİ SİLME ENGELİ)
// Silinmek istenen ID, o an giriş yapan admin'in ID'si ile aynı mı?
if ($id_to_delete == $admin_id) {
    // HATA! Kendi kendini silemez.
    header('Location: ../admin/kullanici-yonetimi/index.php?status=self_delete_error');
    exit;
}

// 6. Veritabanından Silme İşlemi
try {
    // Diğer tüm kontrollerden geçti, silme işlemi güvenli.
    $stmt = $db->prepare("DELETE FROM kullanicilar WHERE id = ?");
    $stmt->execute([$id_to_delete]);

    // 7. Başarılı! Personel listesine geri dön.
    header('Location: ../admin/kullanici-yonetimi/index.php?status=deleted');
    exit;

} catch (PDOException $e) {
    // Veritabanı hatası
    header('Location: ../admin/kullanici-yonetimi/index.php?status=error');
    exit;
}
?>