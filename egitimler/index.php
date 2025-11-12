<?php
// 1. Header (Navbar, Güvenlik, CSS)
require_once '../includes/header.php'; 

// 2. Veritabanı
require_once '../includes/db_baglanti.php';
?>

<div class="container mt-4">

    <div class="row mb-3">
        <div class="col-12">
            <h1><i class="bi bi-book-half"></i> Eğitim Kütüphanesi</h1>
            <p class="text-muted">Birlik personelinin alması gereken standart eğitimler ve dokümanlar.</p>
        </div>
    </div>
    <hr>

    <div class="row">
        <div class="col-12">
            <div class="card bg-dark text-light border-secondary shadow-sm">
                <div class="list-group list-group-flush">
                    <?php
                    // 3. Veritabanından eğitimleri çek
                    try {
                        $stmt = $db->query("SELECT id, egitim_adi, kisa_aciklama FROM egitimler ORDER BY id DESC");

                        if ($stmt->rowCount() > 0) {
                            
                            // 4. Her bir eğitimi 'liste elemanı' olarak bas
                            while ($egitim = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                ?>
                                <a href="../egitim/?id=<?php echo $egitim['id']; ?>" 
                                   class="list-group-item list-group-item-action bg-dark text-light d-flex justify-content-between align-items-center">
                                    
                                    <div class="me-auto">
                                        <div class="fw-bold fs-5 text-primary"><?php echo htmlspecialchars($egitim['egitim_adi']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($egitim['kisa_aciklama']); ?></small>
                                    </div>
                                    
                                    <i class="bi bi-chevron-right fs-4 text-muted"></i>

                                </a>
                                <?php
                            } // while biter

                        } else {
                            // 5. Hiç eğitim bulunamazsa (Bootstrap Alert)
                            echo "<div class='list-group-item bg-dark text-light'>";
                            echo "<div class='alert alert-secondary mb-0'>Kütüphanede kayıtlı eğitim materyali bulunmamaktadır.</div>";
                            echo "</div>";
                        }

                    } catch (PDOException $e) {
                        // 6. Veritabanı hatası
                        echo "<div class='list-group-item bg-dark text-light'>";
                        echo "<div class='alert alert-danger mb-0'>Hata: Eğitimler çekilemedi.</div>";
                        echo "</div>";
                    }
                    ?>
                </div> </div> </div>
    </div> </div> <?php
// 7. Footer
require_once '../includes/footer.php'; 
?>