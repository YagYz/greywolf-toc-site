<?php
// 1. Header (Yeni Navbar, Güvenlik, CSS)
require_once '../includes/header.php'; 

// 2. ADMİN GÜVENLİK KONTROLÜ
if ($_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/dashboard/');
    exit;
}

// 3. Veritabanı bağlantısı
require_once '../includes/db_baglanti.php';

// 4. Hızlı İstatistikleri Çek
try {
    // Toplam Personel
    $toplam_personel = $db->query("SELECT COUNT(id) FROM kullanicilar")->fetchColumn();
    
    // Toplam Görev
    $toplam_gorev = $db->query("SELECT COUNT(id) FROM gorevler")->fetchColumn();
    
    // Bekleyen (gonderildi) Dilekçeler
    // === HATA BURADAYDI, DÜZELTİLDİ ===
    // 'dilekceler_porlar' -> 'dilekceler_raporlar'
    $bekleyen_dilekce = $db->query("SELECT COUNT(id) FROM dilekceler_raporlar WHERE durum = 'gonderildi'")->fetchColumn();

} catch (PDOException $e) {
    // Hata olursa varsayılan değer ata
    $toplam_personel = $toplam_gorev = $bekleyen_dilekce = 'Hata';
}
?>

<div class="container mt-4">

    <div class="row mb-3">
        <div class="col-12">
            <h1><i class="bi bi-gear-wide-connected"></i> Komuta Merkezi (Admin Paneli)</h1>
            <p class="text-muted">Sistem durumu ve yönetim modülleri.</p>
        </div>
    </div>
    <hr>

    <div class="row g-4">
        
        <div class="col-md-4">
            <div class="card bg-dark text-light border-secondary shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="bi bi-people-fill fs-1 text-primary"></i>
                    <h5 class="card-title mt-2">Toplam Personel</h5>
                    <p class="display-4 fw-bold mb-1"><?php echo $toplam_personel; ?></p>
                    <a href="kullanici-yonetimi/" class="btn btn-outline-primary btn-sm mt-2">
                        Personeli Yönet &raquo;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-dark text-light border-secondary shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="bi bi-target fs-1 text-primary"></i>
                    <h5 class="card-title mt-2">Planlı Görevler</h5>
                    <p class="display-4 fw-bold mb-1"><?php echo $toplam_gorev; ?></p>
                    <a href="gorev-yonetimi/" class="btn btn-outline-primary btn-sm mt-2">
                        Görevleri Yönet &raquo;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-dark text-light border-danger shadow-sm h-100"> 
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="bi bi-exclamation-triangle-fill fs-1 text-danger"></i>
                    <h5 class="card-title mt-2">Bekleyen Dilekçeler</h5>
                    <p class="display-4 fw-bold mb-1"><?php echo $bekleyen_dilekce; ?></p>
                    <a href="dilekce-yonetimi/" class="btn btn-outline-danger btn-sm mt-2">
                        Dilekçeleri Oku &raquo;
                    </a>
                </div>
            </div>
        </div>

    </div> </div> <?php
// 6. Footer
require_once '../includes/footer.php'; 
?>