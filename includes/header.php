<?php
// Merkezi session yöneticisi
require_once 'session_manager.php'; 

// MERKEZİ GÜVENLİK KONTROLÜ
if (!isset($_SESSION['kullanici_id'])) {
    header('Location: /armapanel/login/'); // Kök dizinden yol ver
    exit;
}

// Timeout Değişkeni
$timeout_suresi = 300; // 5 dakika

// PHP TARAFLI HAREKETSİZLİK KONTROLÜ
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout_suresi)) {
    session_unset();
    session_destroy();
    header('Location: /armapanel/login/?error=timeout');
    exit;
}
$_SESSION['last_activity'] = time(); 
?>
<!DOCTYPE html>
<html lang="tr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greywolf Tactical Unit | TOC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="/armapanel/css/military-theme.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-dark text-light">

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container-fluid">
    
    <a class="navbar-brand fw-bold" href="/armapanel/dashboard/">
        <i class="bi bi-shield-shaded"></i> Greywolf Tactical Unit
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#anaNavMenu" aria-controls="anaNavMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="anaNavMenu">
      
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="/armapanel/dashboard/">Ana Panel (SOC)</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/armapanel/gorevler/">Görevler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/armapanel/egitimler/">Eğitimler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/armapanel/dilekce/">Dilekçe & Rapor</a>
        </li>
      </ul>
      
      <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
        <ul class="navbar-nav mb-2 mb-lg-0">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-danger fw-bold" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-gear-fill"></i> KOMUTA MERKEZİ
              </a>
              <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="adminDropdown">
                <li><a class="dropdown-item" href="/armapanel/admin/kullanici-yonetimi/">Personel Yönetimi</a></li>
                <li><a class="dropdown-item" href="/armapanel/admin/gorev-yonetimi/">Görev Yönetimi</a></li>
                <li><a class="dropdown-item" href="/armapanel/admin/dilekce-yonetimi/">Dilekçe Yönetimi</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="/armapanel/admin/">Admin Ana Panel</a></li>
              </ul>
            </li>
        </ul>
      <?php endif; ?>

      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i>
            <?php echo htmlspecialchars($_SESSION['isim']); ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="/armapanel/dashboard/">Panelim</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <a class="dropdown-item text-danger-emphasis" href="/armapanel/actions/logout.php">
                    <i class="bi bi-box-arrow-right"></i> Çıkış Yap
                </a>
            </li>
          </ul>
        </li>
      </ul>

    </div>
  </div>
</nav>