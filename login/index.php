<?php
// Merkezi session yöneticisi
require_once '../includes/session_manager.php'; 

// Eğer kullanıcı zaten giriş yapmışsa, onu dashboard'a yönlendir
if (isset($_SESSION['kullanici_id'])) {
    header('Location: ../dashboard/');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr" data-bs-theme="dark"> <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greywolf Tactical Unit | TOC - Giriş</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="/armapanel/css/military-theme.css">
    
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-dark text-light">

    <div class="card shadow-lg" style="width: 25rem;">
        <div class="card-body p-4 p-md-5">
            
            <h2 class="card-title text-center mb-4">Birlik Paneli Giriş</h2>

            <?php
            if (isset($_GET['error'])) {
                $errorMsg = "Bilinmeyen hata.";
                if ($_GET['error'] == 1) {
                    $errorMsg = "Kullanıcı adı veya şifre hatalı.";
                } elseif ($_GET['error'] == 'timeout') {
                    $errorMsg = "Oturumunuz zaman aşımına uğradı.";
                }
                echo '<div class="alert alert-danger" role="alert">' . $errorMsg . '</div>';
            }
            ?>

            <form action="../actions/login.php" method="POST">
                
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="kullanici_adi" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
                    <label for="kullanici_adi">Kullanıcı Adı</label>
                </div>
                
                <div class="form-floating mb-4">
                    <input type="password" class="form-control" id="sifre" name="sifre" placeholder="Şifre" required>
                    <label for="sifre">Şifre</label>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 btn-lg">
                    Giriş Yap
                </button>
                
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>