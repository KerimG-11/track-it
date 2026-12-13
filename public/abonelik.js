const form = document.querySelector("#abonelikFormu");
const pencere = document.querySelector("#pencere");
const liste = document.querySelector("#liste");
const kaydet = document.querySelector("#kaydet");
const filtreler = ["arama", "kategoriFiltre", "durumFiltre", "sirala", "siklikFiltre"].map(id => document.querySelector("#" + id));
let abonelikler = [];
let duzenlenenId = null;


const HAZIRLAR = [
    ["Netflix", "Eğlence"], ["Spotify", "Müzik"], ["YouTube Premium", "Eğlence"], ["Amazon Prime", "Alışveriş"],
    ["iCloud", "Yazılım"], ["Disney+", "Eğlence"], ["Spor Salonu", "Sağlık ve Spor"], ["İnternet", "Fatura"]
];

function formuAc(abonelik = null) {
    form.reset();
    duzenlenenId = abonelik ? abonelik.id : null;
    if (abonelik) {
        for (const alan of ["ad", "ucret", "siklik", "ilk_odeme", "kategori", "durum", "deneme_bitis", "not"]) {
            form.elements[alan].value = abonelik[alan] ?? "";
        }
    }
    document.querySelector("#formBaslik").textContent = abonelik ? "Aboneliği düzenle" : "Abonelik ekle";
    document.querySelector("#hazirlar").hidden = abonelik !== null;
    document.querySelector("#formHata").textContent = "";
    kaydet.textContent = abonelik ? "Güncelle" : "Ekle";
    pencere.showModal();
}

async function okuVeCiz() {
    abonelikler = await istek("GET");
    listeyiGoster();
}

function dugme(metin, sinif, tiklama) {
    const yeni = eleman("button", sinif, metin);
    yeni.type = "button";
    yeni.addEventListener("click", tiklama);
    return yeni;
}


function sade(metin) {
    return metin.toLocaleLowerCase("tr-TR").replace(/ı/g, "i");
}

function filtrelenmisListe() {
    const [arama, kategori, durum, sirala, siklik] = filtreler.map(e => e.value);
    const karsilastir = {
        tarih: (a, b) => a.sonraki.localeCompare(b.sonraki),
        ad: (a, b) => a.ad.localeCompare(b.ad, "tr"),
        pahali: (a, b) => b.aylik - a.aylik,
        ucuz: (a, b) => a.aylik - b.aylik
    };
    return abonelikler
        .filter(a => sade(a.ad).includes(sade(arama.trim()))
            && (kategori === "" || a.kategori === kategori)
            && (durum === "" || a.durum === durum)
            && (siklik === "" || a.siklik === siklik))
        .sort(karsilastir[sirala]);
}

function kart(abonelik) {
    const li = eleman("li", "kart" + (abonelik.durum === "durduruldu" ? " durdu" : ""));
    const bas = eleman("div", "satir");
    const bilgi = eleman("div", "bilgi");
    bilgi.append(eleman("strong", "", abonelik.ad), eleman("small", "", abonelik.kategori));
    bas.append(avatar(abonelik), bilgi);

    const tutar = eleman("p", "tutar", para(abonelik.ucret));
    tutar.append(eleman("small", "", " / " + abonelik.siklik_etiketi.toLocaleLowerCase("tr-TR")));

    const rozetler = eleman("div", "rozetler");
    if (abonelik.durum === "durduruldu") {
        rozetler.append(eleman("span", "rozet", "Durduruldu"));
    } else {
        const gun = abonelik.kalan === 0 ? "Bugün" : abonelik.kalan + " gün";
        rozetler.append(eleman("span", "rozet" + (abonelik.kalan <= 3 ? " acil" : ""), tarih(abonelik.sonraki) + " · " + gun));
    }
    if (abonelik.eski_ucret > 0 && abonelik.eski_ucret !== abonelik.ucret) {
        const zam = abonelik.ucret > abonelik.eski_ucret;
        rozetler.append(eleman("span", "rozet " + (zam ? "acil" : "iyi"), (zam ? "▲ Zam: " : "▼ İndirim: ") + "önce " + para(abonelik.eski_ucret)));
    }

    const eylemler = eleman("div", "eylemler");
    eylemler.append(
        dugme("Düzenle", "ikincil", () => formuAc(abonelik)),
        dugme("Sil", "sil", async () => {
            if (!window.confirm("“" + abonelik.ad + "” silinsin mi?")) return;
            try {
                await istek("DELETE", { id: abonelik.id });
                await okuVeCiz();
                bildirim("Abonelik silindi.");
            } catch (hata) { bildirim(hata.message, true); }
        })
    );
    li.append(bas, tutar, rozetler, eleman("p", "not", abonelik.not), eylemler);
    return li;
}

function listeyiGoster() {
    const gorunenler = filtrelenmisListe();
    liste.replaceChildren(...gorunenler.map(kart));
    if (gorunenler.length === 0) {
        liste.append(eleman("li", "kart bos", abonelikler.length === 0 ? "Henüz abonelik eklenmedi." : "Uygun kayıt bulunamadı."));
    }
    document.querySelector("#sayac").textContent = gorunenler.length + " / " + abonelikler.length + " abonelik";
}

for (const [ad, kategori] of HAZIRLAR) {
    document.querySelector("#hazirlar").append(dugme(ad, "ikincil", () => {
        form.elements.ad.value = ad;
        form.elements.kategori.value = kategori;
        form.elements.ucret.focus();
    }));
}


for (const filtre of filtreler) {
    const anahtar = "abonelik_" + filtre.id;
    const kayitli = tercihOku(anahtar);
    if (kayitli !== null) {
        filtre.value = kayitli;
        
        if (filtre.tagName === "SELECT" && filtre.selectedIndex === -1) filtre.selectedIndex = 0;
    }
    filtre.addEventListener("input", () => {
        tercihYaz(anahtar, filtre.value);
        listeyiGoster();
    });
}

document.querySelector("#temizle").addEventListener("click", () => {
    for (const filtre of filtreler) {
        filtre.value = filtre.id === "sirala" ? "tarih" : "";
        tercihYaz("abonelik_" + filtre.id, filtre.value);
    }
    listeyiGoster();
});

document.querySelector("#yeni").addEventListener("click", () => formuAc());
document.querySelector("#vazgec").addEventListener("click", () => pencere.close());
form.addEventListener("submit", async event => {
    event.preventDefault();
    const veri = Object.fromEntries(new FormData(form));
    const guncelleme = duzenlenenId !== null;
    if (guncelleme) veri.id = duzenlenenId;
    kaydet.disabled = true;
    try {
        await istek(guncelleme ? "PATCH" : "POST", veri);
        pencere.close();
        await okuVeCiz();
        bildirim(guncelleme ? "Abonelik güncellendi." : "Abonelik eklendi.");
    } catch (hata) {
        document.querySelector("#formHata").textContent = hata.message;
    } finally {
        kaydet.disabled = false;
    }
});

okuVeCiz().catch(hata => bildirim(hata.message, true));
