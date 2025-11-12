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
            <h1><i class="bi bi-target"></i> Görev Yönetimi</h1>
            <p class="text-muted">Mevcut, geçmiş ve gelecek tüm operasyonlar.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="gorev-ekle.php" class="btn btn-primary btn-lg">
                <i class="bi bi-plus-circle-fill me-2"></i> Yeni Görev Planla
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'success') {
                    echo "<div class='alert alert-success'><i class='bi bi-check-circle-fill me-2'></i>Operasyon başarıyla planlandı/güncellendi.</div>";
                } elseif ($_GET['status'] == 'deleted') {
                    echo "<div class='alert alert-warning'><i class='bi bi-trash-fill me-2'></i>Operasyon sistemden silindi.</div>";
                }
            }
            ?>
        </div>
    </div>

    <div class="card bg-dark text-light border-secondary shadow-sm">
        <div class="card-header fw-bold">Planlı Görev Listesi</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Operasyon Adı</th>
                            <th scope="col">Operasyon Tarihi</th>
                            <th scope="col" class="text-end">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $stmt = $db->query("SELECT id, gorev_adi, gorev_tarihi FROM gorevler ORDER BY gorev_tarihi DESC");
                            if ($stmt->rowCount() > 0) {
                                while ($gorev = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($gorev['gorev_adi']); ?></strong></td>
                                        <td><?php echo date('d M Y, H:i', strtotime($gorev['gorev_tarihi'])); ?></td>
                                        <td class="text-end">
                                            <div class="btn-group" role="group">
                                                <a href="gorev-duzenle.php?id=<?php echo $gorev['id']; ?>" class="btn btn-sm btn-outline-primary">Düzenle</a>
                                                <a href="../../actions/admin_gorev_sil.php?id=<?php echo $gorev['id']; ?>" class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('OPERASYON İPTALİ! Bu görevi ve tüm katılım kayıtlarını kalıcı olarak silmek istediğinizden emin misiniz?');">Sil</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center p-3'>Sistemde kayıtlı operasyon bulunamadı.</td></tr>";
                            }
                        } catch (PDOException $e) {
                            echo "<tr><td colspan='3' class='text-danger text-center p-3'>Hata: Görev listesi çekilemedi.</td></tr>";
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