<?php
require_once '../../includes/header.php'; 
if ($_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/dashboard/');
    exit;
}
require_once '../../includes/db_baglanti.php';

$gorev_id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) $gorev_id = intval($_GET['id']);
else { header('Location: index.php?status=gecersiz_id'); exit; }

try {
    $stmt = $db->prepare("SELECT * FROM gorevler WHERE id = ?");
    $stmt->execute([$gorev_id]);
    $gorev = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$gorev) { header('Location: index.php?status=gorev_yok'); exit; }
} catch (PDOException $e) { die("Veritabanı hatası: " . $e->getMessage()); }
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h1 class="h2"><i class="bi bi-pencil-square"></i> Görev Bilgilerini Düzenle</h1>
            <p class="text-muted">Operasyon: <?php echo htmlspecialchars($gorev['gorev_adi']); ?></p>
            <hr>
            
            <div class="card bg-dark text-light border-secondary shadow-sm">
                <div class="card-body p-4">

                    <?php
                    if (isset($_GET['status']) && $_GET['status'] == 'error') {
                        echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>Hata! Güncelleme sırasında bir sorun oluştu.</div>";
                    }
                    ?>

                    <form action="../../actions/admin_gorev_duzenle.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $gorev['id']; ?>">
                        
                        <div class="mb-3">
                            <label for="gorev_adi" class="form-label">Operasyon Adı:</label>
                            <input type="text" id="gorev_adi" name="gorev_adi" class="form-control" value="<?php echo htmlspecialchars($gorev['gorev_adi']); ?>" required>
                        </div>
                        
                        <div class_row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="gorev_tarihi" class="form-label">Operasyon Tarihi ve Saati:</label>
                                <input type="datetime-local" id="gorev_tarihi" name="gorev_tarihi" class="form-control" 
                                       value="<?php echo date('Y-m-d\TH:i', strtotime($gorev['gorev_tarihi'])); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kapak_fotografi_url" class="form-label">Kapak Fotoğrafı URL'si:</label>
                                <input type="text" id="kapak_fotografi_url" name="kapak_fotografi_url" class="form-control" 
                                       value="<?php echo htmlspecialchars($gorev['kapak_fotografi_url']); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="kisa_aciklama" class="form-label">Kısa Açıklama:</label>
                            <textarea id="kisa_aciklama" name="kisa_aciklama" class="form-control" rows="3" required><?php echo htmlspecialchars($gorev['kisa_aciklama']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="uzun_aciklama" class="form-label">Uzun Açıklama:</label>
                            <textarea id="uzun_aciklama" name="uzun_aciklama" class="form-control" rows="6"><?php echo htmlspecialchars($gorev['uzun_aciklama']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="intel_bilgileri" class="form-label">İstihbarat (Intel) Bilgileri (HTML Kullanın)</label>
                            <textarea id="intel_bilgileri" name="intel_bilgileri" class="form-control" rows="8"><?php echo htmlspecialchars($gorev['intel_bilgileri']); ?></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php" class="btn btn-secondary">İptal Et</a>
                            <button type="submit" class="btn btn-primary">Değişiklikleri Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../../includes/footer.php'; 
?>