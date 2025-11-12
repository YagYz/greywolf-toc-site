<?php
// 1. Header
require_once '../../includes/header.php'; 

// 2. ADMİN GÜVENLİK KONTROLÜ
if ($_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/dashboard/');
    exit;
}

// 3. Veritabanı
require_once '../../includes/db_baglanti.php';
?>

<div class="container mt-4">

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h1><i class="bi bi-people-fill"></i> Personel Yönetimi</h1>
            <p class="text-muted">Tüm kayıtlı personelin listesi, rolleri ve aktiviteleri.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="kullanici-ekle.php" class="btn btn-primary btn-lg">
                <i class="bi bi-person-plus-fill me-2"></i> Yeni Personel Ekle
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'success') {
                    echo "<div class='alert alert-success'><i class='bi bi-check-circle-fill me-2'></i>Personel başarıyla eklendi/güncellendi.</div>";
                } elseif ($_GET['status'] == 'deleted') {
                    echo "<div class='alert alert-warning'><i class='bi bi-trash-fill me-2'></i>Personel başarıyla silindi.</div>";
                } elseif ($_GET['status'] == 'self_delete_error') {
                    echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>HATA! Aktif olarak giriş yaptığınız kendi hesabınızı silemezsiniz.</div>";
                }
            }
            ?>
        </div>
    </div>

    <div class="card bg-dark text-light border-secondary shadow-sm">
        <div class="card-header fw-bold">Personel Listesi</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Sicil No</th>
                            <th scope="col">İsim Soyisim</th>
                            <th scope="col">Rütbe</th>
                            <th scope="col">Rol</th>
                            <th scope="col">Son Giriş Tarihi</th>
                            <th scope="col" class="text-end">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $stmt = $db->query("SELECT id, sicil_no, isim, soyisim, rutbe, rol, son_giris FROM kullanicilar ORDER BY isim ASC");
                            if ($stmt->rowCount() > 0) {
                                while ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($user['sicil_no']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($user['isim'] . ' ' . $user['soyisim']); ?></td>
                                        <td><?php echo htmlspecialchars($user['rutbe']); ?></td>
                                        <td>
                                            <?php if($user['rol'] == 'admin'): ?>
                                                <span class="badge bg-danger"><i class="bi bi-gear-fill me-1"></i> Admin</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><i class="bi bi-person-fill me-1"></i> Kullanıcı</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            if ($user['son_giris']) {
                                                echo date('d M Y, H:i', strtotime($user['son_giris']));
                                            } else {
                                                echo "<span class='text-muted'>Hiç giriş yapmadı</span>";
                                            }
                                            ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group" role="group">
                                                <a href="kullanici-duzenle.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary">Düzenle</a>
                                                <a href="../../actions/admin_kullanici_sil.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('DİKKAT! Bu personeli kalıcı olarak silmek istediğinizden emin misiniz?');">Sil</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center p-3'>Kayıtlı personel bulunamadı.</td></tr>";
                            }
                        } catch (PDOException $e) {
                            echo "<tr><td colspan='6' class='text-danger text-center p-3'>Hata: Personel listesi çekilemedi.</td></tr>";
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