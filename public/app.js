// Bütün sayfaların ortak fonksiyonları. defer ile yüklenir.
const csrf = document.querySelector('meta[name="csrf-token"]').content;
const RENKLER = {
    "Eğlence": "#e5484d", "Müzik": "#1f9d63", "Fatura": "#2f6fed", "Yazılım": "#7c4dff",
    "Eğitim": "#d97706", "Sağlık ve Spor": "#0d9488", "Alışveriş": "#d6409f", "Diğer": "#64748b"
};

async function istek(method, veri, adres = "api/abonelikler.php") {
    const secenekler = veri === undefined ? { method } : {
        method,
        headers: { "Content-Type": "application/json", "X-CSRF-Token": csrf },
        body: JSON.stringify(veri)
    };
    const cevap = await fetch(adres, secenekler);
    if (cevap.status === 401) {
        window.location.assign("giris.php");
        throw new Error("Oturum kapandı. Yeniden giriş yapın.");
    }
    const sonuc = await cevap.json();
    if (!cevap.ok) throw new Error(sonuc.mesaj || "İşlem tamamlanamadı.");
    return sonuc;
}

function bildirim(metin, hata = false) {
    const mesaj = document.querySelector("#mesaj");
    mesaj.textContent = metin;
    mesaj.classList.toggle("hata", hata);
}


function tercihOku(anahtar) {
    try { return localStorage.getItem(anahtar); } catch (hata) { return null; }
}

function tercihYaz(anahtar, deger) {
    try { localStorage.setItem(anahtar, deger); } catch (hata) {  }
}

function para(tutar) {
    return tutar.toLocaleString("tr-TR", { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + " ₺";
}

function tarih(metin) {
    return metin.split("-").reverse().join(".");
}


function eleman(etiket, sinif = "", metin = "") {
    const yeni = document.createElement(etiket);
    yeni.className = sinif;
    yeni.textContent = metin;
    return yeni;
}

function avatar(abonelik) {
    const daire = eleman("span", "avatar", Array.from(abonelik.ad)[0].toLocaleUpperCase("tr-TR"));
    daire.style.background = RENKLER[abonelik.kategori] || "#64748b";
    return daire;
}


function satir(abonelik, ayrinti, tutar) {
    const li = eleman("li", "satir");
    const bilgi = eleman("div", "bilgi");
    bilgi.append(eleman("strong", "", abonelik.ad), eleman("small", "", ayrinti));
    li.append(avatar(abonelik), bilgi, eleman("b", "", tutar));
    return li;
}


function odemeGunu(abonelik, yil, ay) {
    const [ilkYil, ilkAy, ilkGun] = abonelik.ilk_odeme.split("-").map(Number);
    const fark = (yil - ilkYil) * 12 + (ay - (ilkAy - 1));
    const aralik = { aylik: 1, uc_aylik: 3, alti_aylik: 6, yillik: 12 }[abonelik.siklik];
    if (fark < 0 || fark % aralik !== 0) return null;
    return Math.min(ilkGun, new Date(yil, ay + 1, 0).getDate());
}

document.querySelector("#temaDugmesi").addEventListener("click", () => {
    const yeni = document.documentElement.dataset.tema === "koyu" ? "acik" : "koyu";
    document.documentElement.dataset.tema = yeni;
    tercihYaz("abonelik_tema", yeni);
});


function bildirimleriBul(abonelikler) {
    const bugun = new Date().setHours(0, 0, 0, 0);
    const sonuc = [];
    for (const a of abonelikler.filter(a => a.durum === "aktif")) {
        if (a.deneme_bitis) {
            const gun = Math.round((new Date(a.deneme_bitis + "T00:00") - bugun) / 86400000);
            if (gun >= 0 && gun <= 14) sonuc.push("⏳ " + a.ad + " deneme süresi " + tarih(a.deneme_bitis) + " tarihinde bitiyor.");
        }
        if (a.kalan <= 3) sonuc.push("💳 " + a.ad + ": " + para(a.ucret) + " · " + (a.kalan === 0 ? "bugün" : a.kalan + " gün sonra"));
    }
    return sonuc;
}

istek("GET").then(abonelikler => {
    const notlar = bildirimleriBul(abonelikler);
    const sayi = document.querySelector("#bildirimSayisi");
    sayi.textContent = notlar.length;
    sayi.hidden = notlar.length === 0;
    document.querySelector("#bildirimListesi").replaceChildren(
        ...(notlar.length ? notlar : ["Yeni bildirim yok."]).map(n => eleman("li", "", n)));
}).catch(() => {  });
