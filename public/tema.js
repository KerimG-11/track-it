
try {
    document.documentElement.dataset.tema = localStorage.getItem("abonelik_tema") === "koyu" ? "koyu" : "acik";
} catch (hata) { /* localStorage engelliyse açık tema */ }
