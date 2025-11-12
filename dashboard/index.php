<?php
// 1. Header (Yeni Navbar'ı ve güvenlik kontrollerini çağırır)
require_once '../includes/header.php'; 
require_once '../includes/db_baglanti.php';

// SOC Dashboard'u için GEREKLİ VERİLERİ ÇEK
try {
    $k_id = $_SESSION['kullanici_id'];
    
    // 1. Personel Bilgileri (Künye için)
    $stmt = $db->prepare("SELECT * FROM kullanicilar WHERE id = ?");
    $stmt->execute([$k_id]);
    $kullanici_bilgisi = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. STAT 1: Aktif Görev Sayısı
    // (Gelecekteki ve tarihi geçmemiş görevler)
    $stmt_gorev = $db->query("SELECT COUNT(id) FROM gorevler WHERE gorev_tarihi >= NOW()");
    $aktif_gorev_sayisi = $stmt_gorev->fetchColumn();

    // 3. STAT 2: Bekleyen Raporlar (Admin ise)
    $bekleyen_rapor_sayisi = 0;
    if ($_SESSION['rol'] == 'admin') {
        $stmt_rapor = $db->query("SELECT COUNT(id) FROM dilekceler_raporlar WHERE durum = 'gonderildi'");
        $bekleyen_rapor_sayisi = $stmt_rapor->fetchColumn();
    }
    
    // 4. MODÜL: Sıradaki Operasyon (En yakın tarihli gelecek görev)
    $stmt_siradaki = $db->query("SELECT id, gorev_adi, gorev_tarihi 
                                 FROM gorevler 
                                 WHERE gorev_tarihi >= NOW() 
                                 ORDER BY gorev_tarihi ASC 
                                 LIMIT 1");
    $siradaki_gorev = $stmt_siradaki->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Dashboard verisi çekilirken hata oluştu: " . $e->getMessage();
    // Hata durumunda boş değer ata
    $kullanici_bilgisi = [];
    $aktif_gorev_sayisi = 0;
    $bekleyen_rapor_sayisi = 0;
    $siradaki_gorev = null;
}
?>

<div class="container-fluid p-3 p-md-4">

    <div class="row mb-3">
        <div class="col-12">
            <h1 class="h2 mb-0">Taktiksel Operasyon Merkezi (TOC)</h1>
            <p class="text-muted">Hoş geldin, <?php echo htmlspecialchars($kullanici_bilgisi['rutbe'] ?? ''); ?> <?php echo htmlspecialchars($kullanici_bilgisi['isim']); ?>.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        
        <div class="col-md-6 col-lg-4">
            <div class="card card-body text-center shadow-sm h-100 border-secondary">
                <i class="bi bi-clipboard-check-fill fs-1 text-primary"></i>
                <h5 class="mt-2">Katıldığın Görevler</h5>
                <p class="display-4 fw-bold mb-0"><?php echo htmlspecialchars($kullanici_bilgisi['katildigi_gorev_sayisi']); ?></p>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-4">
            <div class="card card-body text-center shadow-sm h-100 border-secondary">
                <i class="bi bi-calendar-event-fill fs-1 text-primary"></i>
                <h5 class="mt-2">Aktif Operasyonlar</h5>
                <p class="display-4 fw-bold mb-0"><?php echo $aktif_gorev_sayisi; ?></p>
            </div>
        </div>
        
        <?php if ($_SESSION['rol'] == 'admin'): ?>
        <div class="col-md-12 col-lg-4">
            <div class="card card-body text-center shadow-sm h-100 border-danger-subtle">
                <i class="bi bi-exclamation-triangle-fill fs-1 text-danger"></i>
                <h5 class="mt-2">Bekleyen Raporlar</h5>
                <p class="display-4 fw-bold mb-0"><?php echo $bekleyen_rapor_sayisi; ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>


    <div class="row g-3">
        
        <div class="col-lg-5">
            
            <div class="card shadow-sm border-secondary mb-3">
                <div class="card-header fw-bold">
                    <i class="bi bi-person-badge-fill"></i> Personel Künyesi
                </div>
                <ul class="list-group list-group-flush">
                    
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent text-light">
                        <span><i class="bi bi-person-vcard-fill me-2"></i>İsim Soyisim:</span>
                        <span class="badge bg-primary-subtle text-primary-emphasis fs-6">
                            <?php echo htmlspecialchars($kullanici_bilgisi['isim'] . ' ' . $kullanici_bilgisi['soyisim']); ?>
                        </span>
                    </li>
                    
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent text-light">
                        <span><i class="bi bi-hash me-2"></i>Sicil No:</span>
                        <span class="badge bg-secondary fs-6">
                            <?php echo htmlspecialchars($kullanici_bilgisi['sicil_no']); ?>
                        </span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent text-light">
                        <span><i class="bi bi-shield-fill-check me-2"></i>Rütbe:</span>
                        <span class="badge bg-secondary fs-6">
                            <?php echo htmlspecialchars($kullanici_bilgisi['rutbe']); ?>
                        </span>
                    </li>
                    
                    <li class="list-group-item bg-transparent text-light">
                        <span><i class="bi bi-boxes me-2"></i>Standart Teçhizat:</span>
                        <pre class="bg-dark p-2 rounded mt-2" style="font-size: 0.9em;"><?php 
                            // Boşsa "Girilmemiş" yazsın
                            echo !empty($kullanici_bilgisi['techizat_bilgisi']) 
                                ? htmlspecialchars($kullanici_bilgisi['techizat_bilgisi']) 
                                : 'Teçhizat bilgisi girilmemiş.'; 
                        ?></pre>
                    </li>
                </ul>
            </div>
            
            <div class="card shadow-sm border-secondary">
                <div class="card-header fw-bold">
                    <i class="bi bi-lightning-fill"></i> Hızlı Erişim
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/armapanel/gorevler/" class="btn btn-primary btn-lg">
                            <i class="bi bi-target"></i> Görev Listesi
                        </a>
                        <a href="/armapanel/dilekce/" class="btn btn-outline-warning">
                            <i class="bi bi-pencil-square"></i> Rapor/Dilekçe Yaz
                        </a>
                    </div>
                </div>
            </div>

        </div>
        
        <div class="col-lg-7">

            <div class="card shadow-sm border-secondary">
                <div class="card-header fw-bold">
                    <i class="bi bi-fire"></i> Acil Intel: Sıradaki Operasyon
                </div>
                <div class="card-body">
                    <?php if ($siradaki_gorev): ?>
                        <h3 class="card-title text-primary"><?php echo htmlspecialchars($siradaki_gorev['gorev_adi']); ?></h3>
                        <p class="card-subtitle mb-2 text-muted">
                            <i class="bi bi-clock-fill"></i> Operasyon Zamanı: 
                            <strong><?php echo date('d M Y, H:i', strtotime($siradaki_gorev['gorev_tarihi'])); ?></strong>
                        </p>
                        <hr>
                        <p>Tüm personel, görev detaylarını incelemek ve katılım durumunu bildirmek için operasyon brifing sayfasına yönlendirilmeli.</p>
                        <a href="/armapanel/gorev/?id=<?php echo $siradaki_gorev['id']; ?>" class="btn btn-primary">
                            Brifing Sayfasına Git &raquo;
                        </a>
                    <?php else: ?>
                        <div class="alert alert-secondary" role="alert">
                            <h4 class="alert-heading">Sistemde Beklemede</h4>
                            <p>Şu anda planlanmış, gelecek tarihli bir operasyon bulunmamaktadır. Komuta merkezinden gelecek yeni intel bekleniyor.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
// 3. Footer
require_once '../includes/footer.php'; 
?>