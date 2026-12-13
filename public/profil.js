const profilFormu = document.querySelector("#profilFormu");
const parolaFormu = document.querySelector("#parolaFormu");

function profiliGoster(profil) {
    document.querySelector("#profilAd").textContent = profil.ad_soyad;
    document.querySelector("#profilEposta").textContent = profil.eposta;
    document.querySelector("#buyukAvatar").textContent = Array.from(profil.ad_soyad)[0].toLocaleUpperCase("tr-TR");
    for (const alan of ["ad_soyad", "eposta", "butce"]) profilFormu.elements[alan].value = profil[alan] ?? "";
}

async function gonder(event, form, basari, sonra) {
    event.preventDefault();
    try {
        const sonuc = await istek("PATCH", Object.fromEntries(new FormData(form)), "api/profil.php");
        sonra(sonuc);
        bildirim(basari);
    } catch (hata) {
        bildirim(hata.message, true);
    }
    window.scrollTo({ top: 0 });
}

profilFormu.addEventListener("submit", e => gonder(e, profilFormu, "Profil güncellendi.", profiliGoster));
parolaFormu.addEventListener("submit", e => gonder(e, parolaFormu, "Parola güncellendi.", () => parolaFormu.reset()));

istek("GET", undefined, "api/profil.php").then(profiliGoster).catch(hata => bildirim(hata.message, true));
istek("GET").then(liste => {
    const aktifler = liste.filter(a => a.durum === "aktif");
    document.querySelector("#profilOzet").textContent = liste.length + " kayıtlı abonelik · " + aktifler.length + " aktif · aylık "
        + para(aktifler.reduce((t, a) => t + a.aylik, 0));
}).catch(hata => bildirim(hata.message, true));
