<?php
// 1. Header (Navbar, Güvenlik, CSS)
require_once '../includes/header.php'; 

// 2. Veritabanı
require_once '../includes/db_baglanti.php';
?>

<div class="container mt-4">

    <div class="row mb-3">
        <div class="col-12">
            <h1><i class="bi bi-pencil-square"></i> Dilekçe ve Rapor Sistemi</h1>
            <p class="text-muted">Komuta merkezine iletmek istediğiniz talepler için bu formu kullanın.</p>
        </div>
    </div>
    <hr>

    <div class="row g-4">

        <div class="col-lg-5">
            <div class="card bg-dark text-light border-secondary shadow-sm">
                <div class="card-header fw-bold">
                    <i class="bi bi-plus-circle-fill me-2"></i>Yeni Dilekçe/Rapor Oluştur
                </div>
                <div class="card-body">
                    
                    <?php
                    if (isset($_GET['status'])) {
                        if ($_GET['status'] == 'success') {
                            echo "<div class='alert alert-success'><i class='bi bi-check-circle-fill me-2'></i>Dilekçeniz başarıyla iletildi.</div>";
                        } elseif ($_GET['status'] == 'empty') {
                            echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>Hata! Başlık veya içerik boş bırakılamaz.</div>";
                        } elseif ($_GET['status'] == 'error') {
                            echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>Hata! Form gönderilirken bir sorun oluştu.</div>";
                        }
                    }
                    ?>
                    
                    <form action="../actions/dilekce_gonder.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="tip" class="form-label">Dilekçe/Rapor Türü:</label>
                            <select name="tip" id="tip" class="form-select" required>
                                <option value="" disabled selected>-- Bir tür seçin --</option>
                                <option value="izin_dilekcesi">İzin Dilekçesi</option>
                                <option value="ekipman_raporu">Ekipman Talep/Hasar Raporu</option>
                                <option value="sikayet_oneri">Şikayet / Öneri</option>
                                <option value="terfi_talebi">Terfi Talebi</option>
                                <option value="diger">Diğer Konular</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="baslik" class="form-label">Başlık / Konu:</label>
                            <input type="text" id="baslik" name="baslik" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="icerik" class="form-label">Detaylı Açıklama:</label>
                            <textarea id="icerik" name="icerik" class="form-control" rows="8" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="bi bi-send-fill me-2"></i>Formu Gönder
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card bg-dark text-light border-secondary shadow-sm">
                <div class="card-header fw-bold">
                    <i class="bi bi-clock-history me-2"></i>Gönderilen Dilekçe ve Raporlar
                </div>
                <div class="card-body p-0"> <div class="table-responsive"> <table class="table table-dark table-striped table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Tarih</th>
                                    <th scope="col">Tür</th>
                                    <th scope="col">Başlık</th>
                                    <th scope="col">Durum</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Sadece bu kullanıcının eski dilekçelerini çek
                                try {
                                    $k_id = $_SESSION['kullanici_id'];
                                    $stmt = $db->prepare("SELECT tarih, tip, baslik, durum 
                                                          FROM dilekceler_raporlar 
                                                          WHERE kullanici_id = ? 
                                                          ORDER BY tarih DESC");
                                    $stmt->execute([$k_id]);

                                    if ($stmt->rowCount() > 0) {
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            
                                            // Duruma göre Bootstrap 'badge' rengi ata
                                            $durum_class = "bg-secondary"; // Varsayılan (gonderildi)
                                            if ($row['durum'] == 'islemde') {
                                                $durum_class = "bg-info text-dark"; // Mavi
                                            } elseif ($row['durum'] == 'onaylandi') {
                                                $durum_class = "bg-success"; // Yeşil
                                            } elseif ($row['durum'] == 'reddedildi') {
                                                $durum_class = "bg-danger"; // Kırmızı
                                            }
                                            
                                            ?>
                                            <tr>
                                                <td><small><?php echo date('d M Y, H:i', strtotime($row['tarih'])); ?></small></td>
                                                <td><small><?php echo htmlspecialchars($row['tip']); ?></small></td>
                                                <td><?php echo htmlspecialchars($row['baslik']); ?></td>
                                                <td>
                                                    <span class="badge <?php echo $durum_class; ?>">
                                                        <?php echo ucfirst($row['durum']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center p-3'>Daha önce gönderilmiş bir kayıt bulunamadı.</td></tr>";
                                    }
                                } catch (PDOException $e) {
                                    echo "<tr><td colspan'4' class='text-danger text-center p-3'>Hata: Dilekçe geçmişi çekilemedi.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div> </div>
            </div>
        </div>

    </div> </div> <?php
// 6. Footer
require_once '../includes/footer.php'; 
?>