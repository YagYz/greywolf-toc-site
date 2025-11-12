<?php
// 1. Session ve DB
require_once '../includes/session_manager.php';
require_once '../includes/db_baglanti.php';

// 2. ADMİN GÜVENLİK KONTROLÜ
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location: /armapanel/login/');
    exit;
}

// 3. GET Kontrolü
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: ../admin/gorev-yonetimi/index.php?status=gecersiz_id');
    exit;
}

$id_to_delete = intval($_GET['id']);

// 4. Veritabanından Sil
try {
    // NOT: 'gorev_katilim' tablosunda 'ON DELETE CASCADE'
    // kuralı olduğu için, bu görevi sildiğimizde
    // bu göreve ait tüm katılım/mazeret kayıtları OTOMATİK olarak silinecektir.
    
    $stmt = $db->prepare("DELETE FROM gorevler WHERE id = ?");
    $stmt->execute([$id_to_delete]);

    // 5. Başarılı! Görev listesine geri dön.
    header('Location: ../admin/gorev-yonetimi/index.php?status=deleted');
    exit;

} catch (PDOException $e) {
    // Hata
    header('Location: ../admin/gorev-yonetimi/index.php?status=error');
    exit;
}
?>