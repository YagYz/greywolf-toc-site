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

            <h1 class="h2"><i class="bi bi-plus-circle-fill"></i> Yeni Görev Planlama Formu</h1>
            <p class="text-muted">Operasyonun tüm detaylarını eksiksiz girin.</p>
            <hr>
            
            <div class="card bg-dark text-light border-secondary shadow-sm">
                <div class="card-body p-4">

                    <?php
                    if (isset($_GET['status']) && $_GET['status'] == 'error') {
                        echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>Hata! Görev planlanırken bir sorun oluştu.</div>";
                    }
                    ?>

                    <form action="../../actions/admin_gorev_ekle.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="gorev_adi" class="form-label">Operasyon Adı:</label>
                            <input type="text" id="gorev_adi" name="gorev_adi" class="form-control" required>
                        </div>
                        
                        <div class_row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="gorev_tarihi" class="form-label">Operasyon Tarihi ve Saati:</label>
                                <input type="datetime-local" id="gorev_tarihi" name="gorev_tarihi" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kapak_fotografi_url" class="form-label">Kapak Fotoğrafı URL'si:</label>
                                <input type="text" id="kapak_fotografi_url" name="kapak_fotografi_url" class="form-control" placeholder="https://... (veya /uploads/resim.jpg)">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="kisa_aciklama" class="form-label">Kısa Açıklama (Görev listesinde görünür):</label>
                            <textarea id="kisa_aciklama" name="kisa_aciklama" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="uzun_aciklama" class="form-label">Uzun Açıklama (Görev detayında görünür):</label>
                            <textarea id="uzun_aciklama" name="uzun_aciklama" class="form-control" rows="6"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="intel_bilgileri" class="form-label">İstihbarat (Intel) Bilgileri (HTML Kullanın)</label>
                            <textarea id="intel_bilgileri" name="intel_bilgileri" class="form-control" rows="8"></textarea>
                            <div class="form-text">
                                ÖNEMLİ: <code>&lt;ul&gt;&lt;li&gt;Bölgede 2 devriye var.&lt;/li&gt;&lt;/ul&gt;</code> gibi HTML etiketleri kullanın.
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php" class="btn btn-secondary">İptal Et</a>
                            <button type="submit" class="btn btn-primary">Görevi Planla ve Yayınla</button>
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