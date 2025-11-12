let inactivityTimer;

// 5 dakika (milisaniye cinsinden)
const logoutTime = 300000; 

function resetTimer() {
    clearTimeout(inactivityTimer);
    inactivityTimer = setTimeout(autoLogout, logoutTime);
}

function autoLogout() {
    alert("Hareketsizlik nedeniyle oturumunuz sonlandırıldı. Lütfen tekrar giriş yapın.");
    // Kök dizine göre güvenli çıkış yolu
    window.location.href = '/armapanel/actions/logout.php'; 
}

// Sayfadaki tüm aktiviteleri dinle ve sayacı sıfırla
window.onload = resetTimer;
document.onmousemove = resetTimer;
document.onkeypress = resetTimer;
document.ontouchstart = resetTimer;
document.onclick = resetTimer; 
document.onscroll = resetTimer;