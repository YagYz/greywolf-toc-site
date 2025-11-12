<?php
require_once '../../includes/header.php'; 
if ($_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/dashboard/');
    exit;
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <h1 class="h2"><i class="bi bi-person-plus-fill"></i> Yeni Personel Kayıt Formu</h1>
            <p class="text-muted">Yeni personelin sicil, rütbe ve giriş bilgilerini oluşturun.</p>
            <hr>
            
            <div class="card bg-dark text-light border-secondary shadow-sm">
                <div class="card-body p-4">

                    <?php
                    if (isset($_GET['status'])) {
                        if ($_GET['status'] == 'empty') {
                            echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>Hata! Kullanıcı adı, sicil no ve şifre boş bırakılamaz.</div>";
                        } elseif ($_GET['status'] == 'duplicate') {
                            echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>HATA! Bu Sicil Numarası veya Kullanıcı Adı zaten kullanılıyor.</div>";
                        }
                    }
                    ?>

                    <form action="../../actions/admin_kullanici_ekle.php" method="POST">
                        
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="isim" class="form-label">İsim:</label>
                                <input type="text" id="isim" name="isim" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="soyisim" class="form-label">Soyisim:</label>
                                <input type="text" id="soyisim" name="soyisim" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sicil_no" class="form-label">Sicil Numarası (Benzersiz):</label>
                                <input type="text" id="sicil_no" name="sicil_no" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="rutbe" class="form-label">Rütbe:</label>
                                <input type="text" id="rutbe" name="rutbe" class="form-control" placeholder="Örn: Er, Çavuş, Teğmen">
                            </div>
                        </div>

                        <hr>
                        
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="kullanici_adi" class="form-label">Kullanıcı Adı (Benzersiz):</label>
                                <input type="text" id="kullanici_adi" name="kullanici_adi" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sifre" class="form-label">Geçici Şifre:</label>
                                <input type="text" id="sifre" name="sifre" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="rol" class="form-label">Yetki Rolü:</label>
                                <select name="rol" id="rol" class="form-select" required>
                                    <option value="kullanici" selected>Kullanıcı (Standart Personel)</option>
                                    <option value="admin">Admin (Komuta Merkezi)</option>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label for="techizat_bilgisi" class="form-label">Standart Teçhizat Bilgisi (Opsiyonel):</label>
                            <textarea id="techizat_bilgisi" name="techizat_bilgisi" class="form-control" rows="5" placeholder="M4A1 (TWS), 6x STANAG, NVG, GPS..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php" class="btn btn-secondary">İptal Et</a>
                            <button type="submit" class="btn btn-primary">Personeli Kaydet</button>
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