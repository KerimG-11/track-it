function topla(dizi, alan) {
    return dizi.reduce((toplam, a) => toplam + a[alan], 0);
}

function bosSatir(hedef, metin) {
    if (hedef.children.length === 0) hedef.append(eleman("li", "bos", metin));
}


function ayinOdemeleri(abonelikler, yil, ay) {
    return abonelikler
        .filter(a => a.durum === "aktif")
        .map(a => ({ abonelik: a, gun: odemeGunu(a, yil, ay) }))
        .filter(o => o.gun !== null)
        .sort((x, y) => x.gun - y.gun);
}


function cizim(etiket, ozellikler, metin = "") {
    const yeni = document.createElementNS("http://www.w3.org/2000/svg", etiket);
    for (const [ad, deger] of Object.entries(ozellikler)) yeni.setAttribute(ad, deger);
    yeni.textContent = metin;
    return yeni;
}


function harcamaGrafigi(abonelikler, butce) {
    const bugun = new Date();
    const yil = bugun.getFullYear();
    const ay = bugun.getMonth();
    const birikimli = (y, a) => {
        const odemeler = ayinOdemeleri(abonelikler, y, a);
        return Array.from({ length: 31 }, (_, i) => odemeler.filter(o => o.gun <= i + 1).reduce((t, o) => t + o.abonelik.ucret, 0));
    };
    const onceki = new Date(yil, ay - 1, 1);
    const bu = birikimli(yil, ay);
    const gecen = birikimli(onceki.getFullYear(), onceki.getMonth());
    const gunSayisi = new Date(yil, ay + 1, 0).getDate();
    const enBuyuk = Math.max(bu[30], gecen[30], butce, 1) * 1.1;
    const x = i => 8 + i / 30 * 584;
    const y = tutar => 200 - tutar / enBuyuk * 180;
    const noktalar = (dizi, ilk, son) => dizi.slice(ilk, son).map((t, i) => x(i + ilk) + "," + y(t)).join(" ");
    const simdi = bugun.getDate() - 1;

    const svg = cizim("svg", { viewBox: "0 0 600 225", class: "grafik", role: "img", "aria-label": "Bu ay ve geçen ayın birikimli ödemeleri" });
    svg.append(
        cizim("polygon", { class: "alan", points: x(0) + ",200 " + noktalar(gecen, 0, 31) + " " + x(30) + ",200" }),
        cizim("polyline", { class: "plan", points: noktalar(bu, simdi, gunSayisi) }),
        cizim("polyline", { class: "gercek", points: noktalar(bu, 0, simdi + 1) }),
        cizim("circle", { class: "nokta", cx: x(simdi), cy: y(bu[simdi]), r: 6 })
    );
    if (butce > 0) {
        svg.append(cizim("line", { class: "butce-cizgisi", x1: 8, x2: 592, y1: y(butce), y2: y(butce) }),
            cizim("text", { x: 8, y: y(butce) - 6 }, "BÜTÇE " + para(butce)));
    }
    for (const gun of [1, 8, 15, 22, 29]) svg.append(cizim("text", { x: x(gun - 1) - 4, y: 220 }, gun));
    document.querySelector("#grafik").append(svg);

    const toplam = bu[30];
    const fark = toplam - gecen[30];
    document.querySelector("#buAy").textContent = para(toplam);
    const yazi = document.querySelector("#karsilastirma");
    yazi.textContent = fark === 0 ? "Geçen ayla aynı" : "Geçen aydan " + para(Math.abs(fark)) + (fark > 0 ? " fazla ↑" : " az ↓");
    yazi.classList.toggle("artti", fark > 0);
}

function ozetiGoster(abonelikler, butce) {
    const aktifler = abonelikler.filter(a => a.durum === "aktif");
    const aylik = topla(aktifler, "aylik");
    const satirlar = [
        ["🔁", "Aylık karşılık", para(aylik)],
        ["📅", "Yıllık toplam", para(aylik * 12)],
        ["🎯", aylik > butce ? "Bütçe aşımı" : "Bütçeden kalan", butce > 0 ? para(Math.abs(butce - aylik)) : "Belirlenmedi"],
        ["⏸️", "Durdurarak tasarruf", para(topla(abonelikler.filter(a => a.durum === "durduruldu"), "aylik"))],
        ["✅", "Aktif abonelik", aktifler.length]
    ];
    for (const [simge, ad, deger] of satirlar) {
        const li = eleman("li", "satir" + (ad === "Bütçe aşımı" ? " asim" : ""));
        li.append(eleman("span", "simge", simge), eleman("span", "bilgi", ad), eleman("b", "", deger));
        document.querySelector("#ozet").append(li);
    }
}


function sonOdemeleriGoster(abonelikler) {
    const bugun = new Date();
    bugun.setHours(0, 0, 0, 0);
    const odemeler = [];
    for (const geri of [0, 1, 2]) {
        const ay = new Date(bugun.getFullYear(), bugun.getMonth() - geri, 1);
        for (const o of ayinOdemeleri(abonelikler, ay.getFullYear(), ay.getMonth())) {
            const gun = new Date(ay.getFullYear(), ay.getMonth(), o.gun);
            const fark = (bugun - gun) / 86400000;
            if (fark >= 0 && fark <= 45) odemeler.push({ gun, abonelik: o.abonelik });
        }
    }
    const liste = document.querySelector("#sonOdemeler");
    let sonGun = "";
    for (const o of odemeler.sort((a, b) => b.gun - a.gun).slice(0, 5)) {
        const gun = o.gun.toLocaleDateString("tr-TR", { day: "numeric", month: "long", year: "numeric" });
        if (gun !== sonGun) liste.append(eleman("li", "gun-basligi", gun));
        sonGun = gun;
        liste.append(satir(o.abonelik, o.abonelik.kategori, para(o.abonelik.ucret)));
    }
    bosSatir(liste, "Henüz ödeme yok.");
}


function haftayiGoster(abonelikler) {
    const aktifler = abonelikler.filter(a => a.durum === "aktif");
    const haftalik = aktifler.filter(a => a.kalan < 7);
    document.querySelector("#haftaOzeti").textContent =
        "Önümüzdeki 7 günde " + haftalik.length + " ödeme var: " + para(topla(haftalik, "ucret")) + ".";

    const siradaki = document.querySelector("#siradaki");
    const enYakin = Math.min(...aktifler.map(a => a.kalan));
    siradaki.hidden = aktifler.length === 0;
    siradaki.textContent = enYakin === 0 ? "Bugün ödeme var" : "Sıradaki ödeme " + enYakin + " gün sonra";

    for (let i = 0; i < 7; i++) {
        const gun = new Date();
        gun.setDate(gun.getDate() + i);
        const odemeler = haftalik.filter(a => a.kalan === i);
        const sutun = eleman("div", i === 0 ? "bugun" : "");
        sutun.append(eleman("small", "", gun.toLocaleDateString("tr-TR", { weekday: "short" })), eleman("strong", "", gun.getDate()));
        for (const a of odemeler) {
            const daire = avatar(a);
            daire.title = a.ad + " · " + para(a.ucret);
            sutun.append(daire);
        }
        if (odemeler.length) sutun.append(eleman("em", "", Math.round(topla(odemeler, "ucret")) + " ₺"));
        document.querySelector("#hafta").append(sutun);
    }
}

function kategorileriGoster(abonelikler) {
    const aktifler = abonelikler.filter(a => a.durum === "aktif");
    const aylik = topla(aktifler, "aylik");
    const toplamlar = {};
    for (const a of aktifler) toplamlar[a.kategori] = (toplamlar[a.kategori] || 0) + a.aylik;

    const liste = document.querySelector("#kategoriler");
    const dilimler = [];
    let baslangic = 0;
    for (const [ad, tutar] of Object.entries(toplamlar).sort((a, b) => b[1] - a[1])) {
        const bitis = baslangic + tutar / aylik * 100;
        dilimler.push(`${RENKLER[ad]} ${baslangic}% ${bitis}%`);
        const li = eleman("li", "aciklama");
        const nokta = eleman("i");
        nokta.style.background = RENKLER[ad];
        li.append(nokta, eleman("span", "", ad), eleman("b", "", "%" + Math.round(bitis - baslangic)));
        liste.append(li);
        baslangic = bitis;
    }
    // Halka grafik CSS conic-gradient ile çizilir; ek kütüphane yok.
    if (dilimler.length) document.querySelector("#halka").style.background = `conic-gradient(${dilimler.join(",")})`;
    bosSatir(liste, "Aktif abonelik yok.");
}

function aylariGoster(abonelikler) {
    const bugun = new Date();
    const aylar = [];
    for (let i = 0; i < 6; i++) {
        const gun = new Date(bugun.getFullYear(), bugun.getMonth() + i, 1);
        const odenenler = abonelikler.filter(a => a.durum === "aktif" && odemeGunu(a, gun.getFullYear(), gun.getMonth()) !== null);
        aylar.push({ ad: gun.toLocaleDateString("tr-TR", { month: "short" }), tutar: topla(odenenler, "ucret") });
    }
    const enBuyuk = Math.max(...aylar.map(a => a.tutar), 1);
    for (const a of aylar) {
        const sutun = eleman("div", "sutun");
        const cubuk = eleman("span");
        cubuk.style.height = a.tutar / enBuyuk * 130 + "px";
        sutun.append(eleman("small", "", Math.round(a.tutar).toLocaleString("tr-TR") + " ₺"), cubuk, eleman("b", "", a.ad));
        document.querySelector("#sutunlar").append(sutun);
    }
}

function selamla() {
    const saat = new Date().getHours();
    const selam = saat >= 5 && saat < 12 ? "Günaydın" : saat >= 12 && saat < 18 ? "İyi günler" : "İyi akşamlar";
    const baslik = document.querySelector("#baslik");
    baslik.textContent = selam + ", " + baslik.dataset.ad;
}

selamla();
Promise.all([istek("GET"), istek("GET", undefined, "api/profil.php")]).then(([abonelikler, profil]) => {
    harcamaGrafigi(abonelikler, profil.butce);
    ozetiGoster(abonelikler, profil.butce);
    sonOdemeleriGoster(abonelikler);
    haftayiGoster(abonelikler);
    kategorileriGoster(abonelikler);
    aylariGoster(abonelikler);
}).catch(hata => bildirim(hata.message, true));
