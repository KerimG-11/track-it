const bugun = new Date();
let gosterilen = new Date(bugun.getFullYear(), bugun.getMonth(), 1);
let abonelikler = [];

function takvimiCiz() {
    const yil = gosterilen.getFullYear();
    const ay = gosterilen.getMonth();
    const takvim = document.querySelector("#takvim");
    const liste = document.querySelector("#ayListesi");
    const odemeler = abonelikler
        .filter(a => a.durum === "aktif")
        .map(a => ({ abonelik: a, gun: odemeGunu(a, yil, ay) }))
        .filter(o => o.gun !== null)
        .sort((a, b) => a.gun - b.gun);

    document.querySelector("#ayAdi").textContent = gosterilen.toLocaleDateString("tr-TR", { month: "long", year: "numeric" });
    document.querySelector("#ayToplami").textContent = odemeler.length + " ödeme · " + para(odemeler.reduce((t, o) => t + o.abonelik.ucret, 0));

    takvim.replaceChildren(...["Pzt", "Sal", "Çar", "Per", "Cum", "Cmt", "Paz"].map(g => eleman("b", "", g)));
    
    const bosluk = (new Date(yil, ay, 1).getDay() + 6) % 7;
    for (let i = 0; i < bosluk; i++) takvim.append(eleman("span"));

    const gunSayisi = new Date(yil, ay + 1, 0).getDate();
    for (let gun = 1; gun <= gunSayisi; gun++) {
        const bugunMu = new Date(yil, ay, gun).toDateString() === bugun.toDateString();
        const kutu = eleman("div", "gun" + (bugunMu ? " bugun" : ""));
        kutu.append(eleman("small", "", gun));
        for (const o of odemeler.filter(o => o.gun === gun)) {
            const etiket = eleman("em", "", o.abonelik.ad);
            etiket.style.background = RENKLER[o.abonelik.kategori];
            etiket.title = o.abonelik.ad + " · " + para(o.abonelik.ucret);
            kutu.append(etiket);
        }
        takvim.append(kutu);
    }

    liste.replaceChildren(...odemeler.map(o =>
        satir(o.abonelik, tarih(`${yil}-${String(ay + 1).padStart(2, "0")}-${String(o.gun).padStart(2, "0")}`), para(o.abonelik.ucret))));
    if (odemeler.length === 0) liste.append(eleman("li", "bos", "Bu ay ödeme yok."));
}

function ayDegistir(adim) {
    gosterilen = new Date(gosterilen.getFullYear(), gosterilen.getMonth() + adim, 1);
    takvimiCiz();
}

document.querySelector("#onceki").addEventListener("click", () => ayDegistir(-1));
document.querySelector("#sonraki").addEventListener("click", () => ayDegistir(1));

istek("GET").then(sonuc => {
    abonelikler = sonuc;
    takvimiCiz();
}).catch(hata => bildirim(hata.message, true));
