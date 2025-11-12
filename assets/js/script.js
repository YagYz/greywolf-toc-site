document.addEventListener('DOMContentLoaded', () => {
    const typedOutput = document.getElementById('typed-output');
    const continueButton = document.getElementById('continue-button');
    const splashScreen = document.getElementById('splash-screen');
    const mainContent = document.getElementById('main-content');
    const scrollArea = document.querySelector('.text-scroll-area'); // Yeni kaydırma alanı

    // Metin içeriği (Önceki ile aynı)
    const textContent = `
<span class="header">[DİKKAT] YASAL UYARI VE SİSTEM ERİŞİM PROJESİ AMACI</span>

Bu web sitesi, tamamen sanal bir oyun olan Arma 3 için tasarlanmış olup, gerçek dünyayı temsil etmeyen bir roleplay (rol yapma) senaryosu çerçevesinde geliştirilmiştir. Site, oyun içerisindeki ekiplerin, birimlerin veya sistemlerin rol akışını desteklemek amacıyla oyun içi senaryolara entegre biçimde kodlanmıştır.

Sitede yer alan tüm içerikler — metinler, görseller, istatistikler, raporlar, kişi bilgileri, unvanlar, cezalar ve operasyon verileri dahil ancak bunlarla sınırlı olmamak üzere — tamamen kurgu olup, herhangi bir gerçek kişi, kurum veya olayı temsil etmemektedir.

<span class="header">PROJE HEDEFLERİ</span>

Bu proje, oyuncuların daha gerçekçi bir roleplay deneyimi yaşamasını sağlamak ve oyun içi organizasyonları yönetmek amacıyla oluşturulmuştur. Web sitesinde yer alan bilgiler:

* Gerçek dünyadaki kurum veya kuruluşlarla hiçbir şekilde bağlantılı değildir,
* Herhangi bir devlet kurumu, kolluk gücü veya yasal merci ile ilişkili değildir,
* Sadece oyun içi dijital etkileşimi desteklemek için kullanılmaktadır.
* Tüm kullanıcılar, bu web sitesinde yer alan verilerin tamamen sanal bir evende geçtiğini, hiçbir hukuki, idari veya resmi geçerliliği bulunmadığını kabul eder.

<span class="header">ÖZET VE YETKİLENDİRME</span>

Bu platform, Arma 3 roleplay topluluğu için hazırlanmış sanal bir proje olup, tüm içerikler yalnızca oyun içi eğlence ve simülasyon amaçlıdır.

[ERİŞİM İÇİN DEVAM BUTONUNA TIKLAYARAK GEREKLİ YASAL UYARILARI OKUDUĞUNUZU ONAYLAYINIZ]
`;

    let i = 0;
    const typingSpeed = 20; 
    let typingInterval;

    // Yazma animasyonu fonksiyonu
    function typeWriter() {
        if (i < textContent.length) {
            // HTML etiket kontrolü
            if (textContent.charAt(i) === '<') {
                const tagEnd = textContent.indexOf('>', i);
                if (tagEnd !== -1) {
                    typedOutput.innerHTML += textContent.substring(i, tagEnd + 1);
                    i = tagEnd + 1;
                }
            } else {
                typedOutput.innerHTML += textContent.charAt(i);
                i++;
            }
            
            // YENİ: Metin yazıldıkça kutuyu otomatik aşağı kaydır
            scrollArea.scrollTop = scrollArea.scrollHeight;

            typingInterval = setTimeout(typeWriter, typingSpeed);
        } else {
            // Yazma bitince imleci ve animasyonu durdur
            typedOutput.style.borderRight = 'none';
            typedOutput.style.animation = 'none';
            continueButton.style.display = 'block';
        }
    }

    // Butona tıklanınca ana içeriği göster
    continueButton.addEventListener('click', () => {
        splashScreen.style.opacity = '0';
        setTimeout(() => {
            splashScreen.style.display = 'none';
            mainContent.style.display = 'block';
        }, 500);
    });

    // Sayfa yüklenir yüklenmez animasyonu başlat
    typeWriter();
});