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
$gorev_id = $_POST['gorev_id'];

// 5. Veritabanı İşlemi (INSERT ... ON DUPLICATE KEY UPDATE)
// Bu sihirli komut şunu der:
// "Bu 'kullanici_id' ve 'gorev_id' ikilisi için bir kayıt eklemeye çalış."
// "EĞER Adım 0'da eklediğimiz 'UNIQUE KEY' kuralı yüzünden hata alırsan (yani kayıt zaten varsa),
// o zaman mevcut kaydı 'UPDATE' et (güncelle)."
$sql = "INSERT INTO gorev_katilim (kullanici_id, gorev_id, durum, mazeret_metni) 
        VALUES (?, ?, 'katiliyor', NULL)
        ON DUPLICATE KEY UPDATE 
            durum = 'katiliyor', 
            mazeret_metni = NULL, 
            bildirim_tarihi = NOW()";

try {
    $stmt = $db->prepare($sql);
    $stmt->execute([$kullanici_id, $gorev_id]);

    // 6. Başarılı. Kullanıcıyı görev detay sayfasına geri yolla (başarı mesajıyla)
    header('Location: ../gorev/?id=' . $gorev_id . '&status=katildi');
    exit;

} catch (PDOException $e) {
    // Hata olursa (örn: görev silinmişse vs.)
    header('Location: ../gorev/?id=' . $gorev_id . '&status=hata');
    exit;
}
?>