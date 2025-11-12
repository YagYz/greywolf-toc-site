<?php
// 1. Header'ı çağırıyoruz. (Yeni Navbar, Güvenlik, CSS)
require_once '../includes/header.php'; 

// 2. Veritabanı bağlantısı
require_once '../includes/db_baglanti.php';
?>

<div class="container mt-4">

    <div class="row mb-3">
        <div class="col-12">
            <h1><i class="bi bi-target"></i> Aktif Görevler</h1>
            <p class="text-muted">Planlanmış ve yaklaşan operasyonların listesi.</p>
        </div>
    </div>
    <hr>

    <div class="row g-4">
    
        <?php
        // 3. Veritabanından görevleri çekme
        try {
            $stmt = $db->query("SELECT id, gorev_adi, kapak_fotografi_url, kisa_aciklama, gorev_tarihi 
                                FROM gorevler 
                                ORDER BY gorev_tarihi DESC");

            if ($stmt->rowCount() > 0) {
                
                // 4. Her görevi BOOTSTRAP KART olarak bas
                while ($gorev = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    
                    <div class="col-md-6 col-lg-4">
                        <div class="card bg-dark text-light border-secondary shadow-sm h-100">
                            
                            <img src="<?php echo htmlspecialchars($gorev['kapak_fotografi_url']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($gorev['gorev_adi']); ?>" 
                                 style="height: 180px; object-fit: cover;">
                            
                            <div class="card-body d-flex flex-column"> <h5 class="card-title text-primary"><?php echo htmlspecialchars($gorev['gorev_adi']); ?></h5>
                                
                                <h6 class="card-subtitle mb-2 text-muted">
                                    <i class="bi bi-clock-fill"></i> 
                                    <?php echo date('d M Y, H:i', strtotime($gorev['gorev_tarihi'])); ?>
                                </h6>
                                
                                <p class="card-text flex-grow-1">
                                    <?php echo htmlspecialchars($gorev['kisa_aciklama']); ?>
                                </p>
                                
                                <a href="../gorev/?id=<?php echo $gorev['id']; ?>" class="btn btn-primary mt-auto">
                                    Görev Detayları &raquo;
                                </a>
                            </div>
                        </div>
                    </div>

                    <?php
                } // while döngüsü biter

            } else {
                // 5. Hiç görev bulunamazsa (Bootstrap Alert Bileşeni)
                echo "<div class='col-12'>";
                echo "<div class='alert alert-secondary' role='alert'>";
                echo "<i class='bi bi-info-circle-fill'></i> Şu anda planlanmış aktif bir görev bulunmamaktadır.";
                echo "</div>";
                echo "</div>";
            }

        } catch (PDOException $e) {
            // 6. Veritabanı hatası olursa
            echo "<div class='col-12'>";
            echo "<div class='alert alert-danger' role='alert'>";
            echo "Hata: Görevler çekilirken bir sorun oluştu.";
            echo "</div>";
            echo "</div>";
        }
        ?>
    </div> </div> <?php
// 7. Footer'ı çağır
require_once '../includes/footer.php'; 
?>