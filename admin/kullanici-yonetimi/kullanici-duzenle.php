<?php
require_once '../../includes/header.php'; 
if ($_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/dashboard/');
    exit;
}
require_once '../../includes/db_baglanti.php';

$user_id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) $user_id = intval($_GET['id']);
else { header('Location: index.php?status=gecersiz_id'); exit; }

try {
    $stmt = $db->prepare("SELECT * FROM kullanicilar WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) { header('Location: index.php?status=kullanici_yok'); exit; }
} catch (PDOException $e) { die("Veritabanı hatası: " . $e->getMessage()); }
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <h1 class="h2"><i class="bi bi-person-gear-fill"></i> Personel Bilgilerini Düzenle</h1>
            <p class="text-muted">
                Personel: <?php echo htmlspecialchars($user['isim'] . ' ' . $user['soyisim']); ?> | 
                Sicil: <?php echo htmlspecialchars($user['sicil_no']); ?>
            </p>
            <hr>
            
            <div class="card bg-dark text-light border-secondary shadow-sm">
                <div class="card-body p-4">

                    <?php
                    if (isset($_GET['status']) && $_GET['status'] == 'duplicate') {
                        echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>HATA! Bu Sicil Numarası veya Kullanıcı Adı zaten kullanılıyor.</div>";
                    }
                    ?>

                    <form action="../../actions/admin_kullanici_duzenle.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                        
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="isim" class="form-label">İsim:</label>
                                <input type="text" id="isim" name="isim" class="form-control" value="<?php echo htmlspecialchars($user['isim']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="soyisim" class="form-label">Soyisim:</label>
                                <input type="text" id="soyisim" name="soyisim" class="form-control" value="<?php echo htmlspecialchars($user['soyisim']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sicil_no" class="form-label">Sicil Numarası (Benzersiz):</label>
                                <input type="text" id="sicil_no" name="sicil_no" class="form-control" value="<?php echo htmlspecialchars($user['sicil_no']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="rutbe" class="form-label">Rütbe:</label>
                                <input type="text" id="rutbe" name="rutbe" class="form-control" value="<?php echo htmlspecialchars($user['rutbe']); ?>">
                            </div>
                        </div>

                        <hr>
                        
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="kullanici_adi" class="form-label">Kullanıcı Adı (Benzersiz):</label>
                                <input type="text" id="kullanici_adi" name="kullanici_adi" class="form-control" value="<?php echo htmlspecialchars($user['kullanici_adi']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sifre" class="form-label text-warning">Yeni Şifre (Boş bırakırsan değişmez)</label>
                                <input type="text" id="sifre" name="sifre" class="form-control border-warning" placeholder="Değiştirmek istemiyorsanız BOŞ BIRAKIN">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="rol" class="form-label">Yetki Rolü:</label>
                                <select name="rol" id="rol" class="form-select" required>
                                    <option value="kullanici" <?php if($user['rol'] == 'kullanici') echo 'selected'; ?>>Kullanıcı</option>
                                    <option value="admin" <?php if($user['rol'] == 'admin') echo 'selected'; ?>>Admin</option>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label for="techizat_bilgisi" class="form-label">Standart Teçhizat Bilgisi (Opsiyonel):</label>
                            <textarea id="techizat_bilgisi" name="techizat_bilgisi" class="form-control" rows="5"><?php echo htmlspecialchars($user['techizat_bilgisi']); ?></textarea>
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