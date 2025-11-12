<?php
require_once '../../includes/header.php'; 
if ($_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/dashboard/');
    exit;
}
require_once '../../includes/db_baglanti.php';

$dilekce_id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) $dilekce_id = intval($_GET['id']);
else { header('Location: index.php?status=gecersiz_id'); exit; }

try {
    $sql = "SELECT d.*, k.isim, k.soyisim, k.sicil_no, k.rutbe 
            FROM dilekceler_raporlar d
            JOIN kullanicilar k ON d.kullanici_id = k.id
            WHERE d.id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$dilekce_id]);
    $dilekce = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$dilekce) { header('Location: index.php?status=dilekce_yok'); exit; }
    
    // 'gonderildi' ise 'islemde' yap
    if ($dilekce['durum'] == 'gonderildi') {
        $update_stmt = $db->prepare("UPDATE dilekceler_raporlar SET durum = 'islemde' WHERE id = ?");
        $update_stmt->execute([$dilekce_id]);
        $dilekce['durum'] = 'islemde'; 
    }
} catch (PDOException $e) { die("Veritabanı hatası: " . $e->getMessage()); }

// Duruma göre Bootstrap 'badge' rengi
$durum_class = "bg-secondary";
if ($dilekce['durum'] == 'islemde') { $durum_class = "bg-info text-dark"; }
elseif ($dilekce['durum'] == 'onaylandi') { $durum_class = "bg-success"; }
elseif ($dilekce['durum'] == 'reddedildi') { $durum_class = "bg-danger"; }
?>

<div class="container mt-4">

    <div class="row mb-3">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-file-earmark-text-fill"></i> Dilekçe Detayı ve İşlem</h1>
            <p class="text-muted">Personele ait talebi inceleyin ve karara bağlayın.</p>
        </div>
    </div>
    
    <div class="row g-4">
        
        <div class="col-lg-7">
            <div class="card bg-dark text-light border-secondary shadow-sm mb-3">
                <div class="card-header fw-bold">
                    Başlık: <?php echo htmlspecialchars($dilekce['baslik']); ?>
                </div>
                <div class="card-body">
                    <h5 class="card-title text-primary">Personel Metni</h5>
                    <pre class="bg-dark p-3 rounded" style="font-size: 1rem; white-space: pre-wrap; word-wrap: break-word;"><?php 
                        echo htmlspecialchars($dilekce['icerik']); 
                    ?></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            
            <div class="card bg-dark text-light border-secondary shadow-sm mb-3">
                <div class="card-header fw-bold"><i class="bi bi-person-badge-fill me-2"></i>Gönderen Personel</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>İsim:</span>
                        <strong><?php echo htmlspecialchars($dilekce['isim'] . ' ' . $dilekce['soyisim']); ?></strong>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Sicil No:</span>
                        <strong><?php echo htmlspecialchars($dilekce['sicil_no']); ?></strong>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Rütbe:</span>
                        <strong><?php echo htmlspecialchars($dilekce['rutbe']); ?></strong>
                    </li>
                </ul>
            </div>
            
            <div class="card bg-dark text-light border-secondary shadow-sm mb-3">
                <div class="card-header fw-bold"><i class="bi bi-info-circle-fill me-2"></i>Dilekçe Bilgisi</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Tarih:</span>
                        <strong><?php echo date('d M Y, H:i', strtotime($dilekce['tarih'])); ?></strong>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                        <span>Tür:</span>
                        <strong><?php echo htmlspecialchars($dilekce['tip']); ?></strong>
                    </li>
                    <li class="list-group-item bg-dark text-light d-flex justify-content-between align-items-center">
                        <span>Mevcut Durum:</span>
                        <span class="badge fs-6 <?php echo $durum_class; ?>"><?php echo ucfirst($dilekce['durum']); ?></span>
                    </li>
                </ul>
            </div>

            <div class="card bg-dark text-light border-warning shadow-sm">
                <div class="card-header fw-bold text-warning-emphasis"><i class="bi bi-gavel me-2"></i>Kararınızı Bildirin</div>
                <div class="card-body">
                    <form action="../../actions/admin_dilekce_durum_guncelle.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $dilekce['id']; ?>">
                        
                        <div class="mb-3">
                            <label for="yeni_durum" class="form-label">Yeni Durum:</label>
                            <select name="yeni_durum" id="yeni_durum" class="form-select">
                                <option value="onaylandi">Onaylandı (Arşivle)</option>
                                <option value="reddedildi">Reddedildi (Arşivle)</option>
                                <option value="islemde" <?php if ($dilekce['durum'] == 'islemde') echo 'selected'; ?>>İşlemde Olarak Kalsın</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Durumu Güncelle</button>
                            <a href="index.php" class="btn btn-secondary">Geri Dön</a>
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