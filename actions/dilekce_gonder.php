<?php
// 1. Session'ı ve Veritabanını hazırla
require_once '../includes/session_manager.php';
require_once '../includes/db_baglanti.php';

// 2. Güvenlik: Giriş yapmış mı?
if (!isset($_SESSION['kullanici_id'])) {
    header('Location: ../login/');
    exit;
}

// 3. Güvenlik: Form POST ile mi geldi?
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../dashboard/');
    exit;
}

// 4. Gelen verileri al
$kullanici_id = $_SESSION['kullanici_id'];
$tip = $_POST['tip'];
$baslik = $_POST['baslik'];
$icerik = $_POST['icerik'];

// 5. Basit Doğrulama (Boş olamazlar)
if (empty(trim($tip)) || empty(trim($baslik)) || empty(trim($icerik))) {
    // Alanlar boş
    header('Location: ../dilekce/?status=empty');
    exit;
}

// 6. Veritabanına Kaydet
// 'durum' varsayılan olarak 'gonderildi' olacak (tabloyu öyle kurmuştuk)
$sql = "INSERT INTO dilekceler_raporlar (kullanici_id, tip, baslik, icerik) 
        VALUES (?, ?, ?, ?)";

try {
    $stmt = $db->prepare($sql);
    $stmt->execute([$kullanici_id, $tip, $baslik, $icerik]);

    // 7. Başarılı. Kullanıcıyı dilekçe sayfasına geri yolla (başarı mesajıyla)
    header('Location: ../dilekce/?status=success');
    exit;

} catch (PDOException $e) {
    // Hata olursa
    // error_log($e->getMessage()); // Gerçek bir projede hatayı logla
    header('Location: ../dilekce/?status=error');
    exit;
}
?>