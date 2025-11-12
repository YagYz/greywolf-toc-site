<?php
// 1. Header
require_once '../includes/header.php'; 
require_once '../includes/db_baglanti.php';

// 2. ID Kontrolü
$egitim_id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $egitim_id = intval($_GET['id']);
} else {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Geçersiz eğitim ID'si.</div></div>";
    require_once '../includes/footer.php';
    exit;
}

// 3. Veritabanından eğitimi çek
try {
    $stmt = $db->prepare("SELECT egitim_adi, uzun_aciklama FROM egitimler WHERE id = ?");
    $stmt->execute([$egitim_id]);
    $egitim = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$egitim) {
        echo "<div class='container mt-4'><div class='alert alert-danger'>Eğitim materyali bulunamadı.</div></div>";
        require_once '../includes/footer.php';
        exit;
    }
    
} catch (PDOException $e) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Veritabanı hatası: " . $e->getMessage() . "</div></div>";
    require_once '../includes/footer.php';
    exit;
}
?>

<div class="container mt-4">

    <div class="row mb-3">
        <div class="col-12">
            <h1 class="text-primary"><?php echo htmlspecialchars($egitim['egitim_adi']); ?></h1>
            <p class="text-muted">Standart Operasyon Prosedürü (SOP) ve Eğitim Dökümanı.</p>
        </div>
    </div>
    <hr>

    <div class="row">
        <div class="col-12">
            <div class="card bg-dark text-light border-secondary shadow-sm">
                <div class="card-header fw-bold">
                    <i class="bi bi-file-text-fill me-2"></i>Eğitim İçeriği ve Prosedürler
                </div>
                <div class="card-body">
                    <?php 
                        // Veritabanından gelen <ul><li>...</li></ul> HTML'ini
                        // direkt basıyoruz.
                        echo $egitim['uzun_aciklama']; 
                    ?>
                </div>
            </div>
            
            <a href="../egitimler/" class="btn btn-secondary mt-3">
                <i class="bi bi-arrow-left-circle me-2"></i> Geri Dön (Tüm Eğitimler)
            </a>
        </div>
    </div> </div> <?php
// 4. Footer
require_once '../includes/footer.php'; 
?>