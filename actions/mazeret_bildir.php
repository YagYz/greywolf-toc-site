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
$mazeret_metni = $_POST['mazeret_metni'];

// Mazeret metninin boş olmadığından emin olalım
if (empty(trim($mazeret_metni))) {
    // Boş mazeret gönderemez
    header('Location: ../gorev/?id=' . $gorev_id . '&status=bosmazeret');
    exit;
}

// 5. Veritabanı İşlemi (INSERT ... ON DUPLICATE KEY UPDATE)
// Bu sefer 'durum'u 'mazeretli' yapıyor ve mazeret metnini kaydediyoruz.
$sql = "INSERT INTO gorev_katilim (kullanici_id, gorev_id, durum, mazeret_metni) 
        VALUES (?, ?, 'mazeretli', ?)
        ON DUPLICATE KEY UPDATE 
            durum = 'mazeretli', 
            mazeret_metni = ?, 
            bildirim_tarihi = NOW()";

try {
    $stmt = $db->prepare($sql);
    // Dikkat: UPDATE kısmında da 'mazeret_metni' gerektiği için 2 kez gönderiyoruz
    $stmt->execute([$kullanici_id, $gorev_id, $mazeret_metni, $mazeret_metni]);

    // 6. Başarılı. Kullanıcıyı görev detay sayfasına geri yolla (başarı mesajıyla)
    header('Location: ../gorev/?id=' . $gorev_id . '&status=mazeret');
    exit;

} catch (PDOException $e) {
    // Hata olursa
    header('Location: ../gorev/?id=' . $gorev_id . '&status=hata');
    exit;
}
?>