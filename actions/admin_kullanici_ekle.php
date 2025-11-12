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
$isim = $_POST['isim'];
$soyisim = $_POST['soyisim'];
$sicil_no = $_POST['sicil_no'];
$rutbe = $_POST['rutbe'];
$kullanici_adi = $_POST['kullanici_adi'];
$sifre = $_POST['sifre'];
$rol = $_POST['rol'];
$techizat_bilgisi = $_POST['techizat_bilgisi'];

// 5. Doğrulama (En önemlileri)
if (empty(trim($kullanici_adi)) || empty(trim($sifre)) || empty(trim($sicil_no))) {
    // Gerekli alanlar boş
    header('Location: ../admin/kullanici-yonetimi/kullanici-ekle.php?status=empty');
    exit;
}

// 6. ŞİFREYİ HASHLE (GÜVENLİK ZORUNLULUĞU)
// Veritabanına ASLA düz metin şifre kaydetmiyoruz!
$hashed_sifre = password_hash($sifre, PASSWORD_DEFAULT);

// 7. Veritabanına Ekle
$sql = "INSERT INTO kullanicilar 
            (isim, soyisim, sicil_no, rutbe, kullanici_adi, sifre, rol, techizat_bilgisi, katildigi_gorev_sayisi) 
        VALUES 
            (?, ?, ?, ?, ?, ?, ?, ?, 0)"; // Yeni kullanıcı 0 görevle başlar

try {
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $isim,
        $soyisim,
        $sicil_no,
        $rutbe,
        $kullanici_adi,
        $hashed_sifre,
        $rol,
        $techizat_bilgisi
    ]);

    // 8. Başarılı! Personel listesine geri dön.
    header('Location: ../admin/kullanici-yonetimi/index.php?status=success');
    exit;

} catch (PDOException $e) {
    // Hata oluştu.
    // Hata kodu 1062 = "Duplicate entry" (Benzersiz anahtar ihlali)
    // Yani sicil_no veya kullanici_adi zaten alınmış.
    if ($e->errorInfo[1] == 1062) {
        // Hata: Bu sicil/kullanıcı adı zaten var
        header('Location: ../admin/kullanici-yonetimi/kullanici-ekle.php?status=duplicate');
        exit;
    } else {
        // Başka bir veritabanı hatası
        // error_log($e->getMessage()); // Hata loglaması
        header('Location: ../admin/kullanici-yonetimi/kullanici-ekle.php?status=error');
        exit;
    }
}
?>