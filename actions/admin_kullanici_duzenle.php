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
$isim = $_POST['isim'];
$soyisim = $_POST['soyisim'];
$sicil_no = $_POST['sicil_no'];
$rutbe = $_POST['rutbe'];
$kullanici_adi = $_POST['kullanici_adi'];
$sifre = $_POST['sifre']; // Yeni şifre (veya boş)
$rol = $_POST['rol'];
$techizat_bilgisi = $_POST['techizat_bilgisi'];

// 5. Doğrulama
if (empty(trim($id)) || empty(trim($kullanici_adi)) || empty(trim($sicil_no))) {
    // Gerekli alanlar boş (ID'nin de gelmesi şart)
    header('Location: ../admin/kullanici-yonetimi/index.php?status=hata');
    exit;
}

// 6. Veritabanı UPDATE İşlemi (Dinamik SQL)
try {
    // Temel SQL sorgusu
    $sql = "UPDATE kullanicilar SET 
                isim = ?, 
                soyisim = ?, 
                sicil_no = ?, 
                rutbe = ?, 
                kullanici_adi = ?, 
                rol = ?, 
                techizat_bilgisi = ?";
    
    // Parametreleri bir diziye topla
    $params = [
        $isim,
        $soyisim,
        $sicil_no,
        $rutbe,
        $kullanici_adi,
        $rol,
        $techizat_bilgisi
    ];

    // 7. OPSİYONEL ŞİFRE GÜNCELLEMESİ
    // Eğer 'sifre' alanı BOŞ DEĞİLSE, sorguya ve parametrelere ekle
    if (!empty(trim($sifre))) {
        // Yeni şifreyi HASHLE
        $hashed_sifre = password_hash($sifre, PASSWORD_DEFAULT);
        
        $sql .= ", sifre = ?"; // Sorguya şifre kısmını ekle
        $params[] = $hashed_sifre; // Parametrelere hash'lenmiş şifreyi ekle
    }

    // 8. Sorguyu bitir (ID'ye göre hangi kullanıcıyı güncelleyeceğini ekle)
    $sql .= " WHERE id = ?";
    $params[] = $id; // Son parametre olarak ID'yi ekle

    // 9. Sorguyu çalıştır
    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    // 10. Başarılı! Personel listesine geri dön.
    header('Location: ../admin/kullanici-yonetimi/index.php?status=success');
    exit;

} catch (PDOException $e) {
    // Hata oluştu.
    // Hata kodu 1062 = "Duplicate entry" (Benzersiz anahtar ihlali)
    // Yani sicil_no veya kullanici_adi zaten alınmış.
    if ($e->errorInfo[1] == 1062) {
        // Hata: Bu sicil/kullanıcı adı zaten var
        // Kullanıcıyı düzenleme sayfasına ID ile geri yolla
        header('Location: ../admin/kullanici-yonetimi/kullanici-duzenle.php?id=' . $id . '&status=duplicate');
        exit;
    } else {
        // Başka bir veritabanı hatası
        header('Location: ../admin/kullanici-yonetimi/kullanici-duzenle.php?id=' . $id . '&status=error');
        exit;
    }
}
?>