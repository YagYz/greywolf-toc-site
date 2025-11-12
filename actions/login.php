<?php
session_start(); // Session'ı başlat

// Veritabanı bağlantısını dahil et
require '../includes/db_baglanti.php';

// Sadece POST metodu ile gelindiyse işlem yap
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Verileri al
    $kullanici_adi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];

    try {
        // 1. Kullanıcıyı bul
        $stmt = $db->prepare("SELECT * FROM kullanicilar WHERE kullanici_adi = ?");
        $stmt->execute([$kullanici_adi]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Kullanıcı varsa VE şifre doğruysa (password_verify çok önemli)
        if ($user && password_verify($sifre, $user['sifre'])) {
            
            // BAŞARILI GİRİŞ
            
            // 3. 'son_giris' tarihini güncelle (Planladığımız gibi)
            $update_stmt = $db->prepare("UPDATE kullanicilar SET son_giris = NOW() WHERE id = ?");
            $update_stmt->execute([$user['id']]);

            // 4. Session (Oturum) değişkenlerini ayarla
            $_SESSION['kullanici_id'] = $user['id'];
            $_SESSION['kullanici_adi'] = $user['kullanici_adi'];
            $_SESSION['isim'] = $user['isim'];
            $_SESSION['rol'] = $user['rol']; // 'admin' veya 'kullanici'
            $_SESSION['last_activity'] = time(); // Hareketsizlik takibi için

            // 5. Dashboard'a yönlendir
            header('Location: ../dashboard/');
            exit;

        } else {
            // BAŞARISIZ GİRİŞ
            // Kullanıcı adı veya şifre hatalı
            header('Location: ../login/?error=1');
            exit;
        }

    } catch (PDOException $e) {
        // Veritabanı hatası
        die("Giriş işlemi sırasında bir hata oluştu: " . $e->getMessage());
    }

} else {
    // POST metodu dışında bir metotla gelinirse (örn: direkt URL yazmak)
    // login sayfasına geri at
    header('Location: ../login/');
    exit;
}
?>