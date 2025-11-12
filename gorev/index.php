<?php
// 1. Header (Navbar, Güvenlik, CSS)
require_once '../includes/header.php'; 
require_once '../includes/db_baglanti.php';

// 2. ID Kontrolü (Aynen kalıyor)
$gorev_id = 0; 
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $gorev_id = intval($_GET['id']);
} else {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Geçersiz görev ID'si.</div></div>";
    require_once '../includes/footer.php';
    exit;
}

try {
    // 3. Görev Bilgilerini Çek (Aynen kalıyor)
    $stmt = $db->prepare("SELECT * FROM gorevler WHERE id = ?");
    $stmt->execute([$gorev_id]);
    $gorev = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$gorev) {
        echo "<div class='container mt-4'><div class='alert alert-danger'>Görev bulunamadı.</div></div>";
        require_once '../includes/footer.php';
        exit;
    }

    // 4. Kullanıcının Katılım Durumunu Çek (Aynen kalıyor)
    $stmt_durum = $db->prepare("SELECT durum FROM gorev_katilim WHERE kullanici_id = ? AND gorev_id = ?");
    $stmt_durum->execute([$_SESSION['kullanici_id'], $gorev_id]);
    $katilim = $stmt_durum->fetch(PDO::FETCH_ASSOC);
    $mevcut_durum = $katilim ? $katilim['durum'] : 'belirsiz';

} catch (PDOException $e) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Veritabanı hatası: " . $e->getMessage() . "</div></div>";
    require_once '../includes/footer.php';
    exit;
}
?>

<div class="container mt-4">

    <div class="row">
        <div class="col-12">
            <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'katildi') {
                    echo "<div class='alert alert-success'><i class='bi bi-check-circle-fill me-2'></i>Başarılı! Operasyona katılımınız onaylandı.</div>";
                } elseif ($_GET['status'] == 'mazeret') {
                    echo "<div class='alert alert-warning'><i class='bi bi-info-circle-fill me-2'></i>Mazeretiniz komuta merkezine iletildi.</div>";
                } elseif ($_GET['status'] == 'bosmazeret') {
                    echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>Hata! Mazeret metni boş bırakılamaz.</div>";
                }
            }
            ?>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-8">
            
            <h1><?php echo htmlspecialchars($gorev['gorev_adi']); ?></h1>
            <p class="text-muted fs-5">
                <i class="bi bi-clock-fill"></i> Operasyon Zamanı: 
                <strong><?php echo date('d M Y, H:i', strtotime($gorev['gorev_tarihi'])); ?></strong>
            </p>
            
            <img class="img-fluid rounded shadow-sm mb-4" 
                 src="<?php echo htmlspecialchars($gorev['kapak_fotografi_url']); ?>" 
                 alt="<?php echo htmlspecialchars($gorev['gorev_adi']); ?>">

            <div class="card bg-dark text-light border-secondary mb-3">
                <div class="card-header fw-bold"><i class="bi bi-file-text-fill me-2"></i>Görev Açıklaması</div>
                <div class="card-body">
                    <p style="white-space: pre-wrap;"><?php echo htmlspecialchars($gorev['uzun_aciklama']); ?></p>
                </div>
            </div>

            <div class="card bg-dark text-light border-secondary">
                <div class="card-header fw-bold text-danger-emphasis"><i class="bi bi-eye-fill me-2"></i>İstihbarat (Intel)</div>
                <div class="card-body">
                    <?php echo $gorev['intel_bilgileri']; // Bu <ul><li> içeriyor, o yüzden echo ediyoruz ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            
            <div class="card bg-dark text-light border-secondary shadow-sm mb-3">
                <div class="card-header fw-bold"><i class="bi bi-person-check-fill me-2"></i>Operasyon Durumunuz</div>
                <div class="card-body text-center">
                    <?php
                    if ($mevcut_durum == 'katiliyor') {
                        echo "<h3 class='mb-0'><span class='badge bg-success fs-4 w-100 p-3'><i class='bi bi-check-circle-fill me-2'></i>KATILIYOR</span></h3>";
                    } elseif ($mevcut_durum == 'mazeretli') {
                        echo "<h3 class='mb-0'><span class='badge bg-danger fs-4 w-100 p-3'><i class='bi bi-x-circle-fill me-2'></i>MAZERETLİ</span></h3>";
                    } else {
                        echo "<h3 class='mb-0'><span class='badge bg-secondary fs-4 w-100 p-3'><i class='bi bi-question-circle-fill me-2'></i>BİLDİRİLMEDİ</span></h3>";
                    }
                    ?>
                </div>
            </div>

            <div class="card bg-dark text-light border-secondary shadow-sm">
                <div class="card-header fw-bold"><i class="bi bi-send-fill me-2"></i>Kararınızı Bildirin</div>
                <div class="card-body d-grid gap-2">
                    
                    <form action="../actions/gorev_katil.php" method="POST" class="d-grid">
                        <input type="hidden" name="gorev_id" value="<?php echo $gorev_id; ?>">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-lg me-2"></i>OPERASYONA KATIL
                        </button>
                    </form>

                    <button type="button" class="btn btn-outline-danger btn-lg" data-bs-toggle="modal" data-bs-target="#mazeretModal">
                        <i class="bi bi-x-lg me-2"></i>MAZERET BİLDİR
                    </button>

                </div>
            </div>
        </div>

    </div> </div> <div class="modal fade" id="mazeretModal" tabindex="-1" aria-labelledby="mazeretModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-light border-secondary">
      
      <form action="../actions/mazeret_bildir.php" method="POST">
        
        <div class="modal-header">
          <h5 class="modal-title" id="mazeretModalLabel"><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Mazeret Bildir</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">
            <p><strong>Görev:</strong> <?php echo htmlspecialchars($gorev['gorev_adi']); ?></p>
            <hr>
            
            <input type="hidden" name="gorev_id" value="<?php echo $gorev_id; ?>">
            
            <div class="mb-3">
                <label for="mazeret_metni" class="form-label">Mazeretinizi detaylıca açıklayın:</label>
                <textarea class="form-control" id="mazeret_metni" name="mazeret_metni" rows="5" required></textarea>
            </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal Et</button>
          <button type="submit" class="btn btn-danger">Mazereti Gönder</button>
        </div>

      </form>

    </div>
  </div>
</div>


<?php
// 7. Footer (JS dahil)
require_once '../includes/footer.php'; 
?>