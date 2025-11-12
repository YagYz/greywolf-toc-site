<?php
require_once '../../includes/header.php'; 
if ($_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/dashboard/');
    exit;
}
require_once '../../includes/db_baglanti.php';
?>

<div class="container mt-4">

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h1><i class="bi bi-folder-fill"></i> Dilekçe Yönetimi</h1>
            <p class="text-muted">Personele ait tüm aktif talepler, raporlar ve şikayetler.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="arsiv.php" class="btn btn-outline-secondary">
                <i class="bi bi-archive-fill me-2"></i> Dilekçe Arşivini Gör
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <?php
            if (isset($_GET['status']) && $_GET['status'] == 'updated') {
                echo "<div class='alert alert-success'><i class='bi bi-check-circle-fill me-2'></i>Dilekçe durumu başarıyla güncellendi.</div>";
            }
            ?>
        </div>
    </div>

    <div class="card bg-dark text-light border-secondary shadow-sm">
        <div class="card-header fw-bold">Aktif Dilekçe Listesi (İşlem Bekleyenler)</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Personel</th>
                            <th scope="col">Sicil No</th>
                            <th scope="col">Tarih</th>
                            <th scope="col">Tür</th>
                            <th scope="col">Başlık</th>
                            <th scope="col">Durum</th>
                            <th scope="col" class="text-end">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $sql = "SELECT d.*, k.isim, k.soyisim, k.sicil_no 
                                    FROM dilekceler_raporlar d
                                    JOIN kullanicilar k ON d.kullanici_id = k.id
                                    WHERE d.durum = 'gonderildi' OR d.durum = 'islemde'
                                    ORDER BY d.tarih ASC";
                            $stmt = $db->query($sql);
                            if ($stmt->rowCount() > 0) {
                                while ($dilekce = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    
                                    // Duruma göre Bootstrap 'badge' rengi
                                    $durum_class = $dilekce['durum'] == 'gonderildi' ? "bg-warning text-dark" : "bg-info text-dark";
                                    
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($dilekce['isim'] . ' ' . $dilekce['soyisim']); ?></td>
                                        <td><strong><?php echo htmlspecialchars($dilekce['sicil_no']); ?></strong></td>
                                        <td><small><?php echo date('d M Y, H:i', strtotime($dilekce['tarih'])); ?></small></td>
                                        <td><small><?php echo htmlspecialchars($dilekce['tip']); ?></small></td>
                                        <td><?php echo htmlspecialchars($dilekce['baslik']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $durum_class; ?>">
                                                <?php echo ucfirst($dilekce['durum']); ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="dilekce-oku.php?id=<?php echo $dilekce['id']; ?>" class="btn btn-sm btn-outline-primary">Oku & İşleme Al</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center p-3'>İşlem bekleyen dilekçe veya rapor bulunmamaktadır.</td></tr>";
                            }
                        } catch (PDOException $e) {
                            echo "<tr><td colspan='7' class='text-danger text-center p-3'>Hata: Dilekçe listesi çekilemedi.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../../includes/footer.php'; 
?>