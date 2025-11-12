<?php
// Bu dosya, tüm session'ları merkezi olarak yönetir.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>