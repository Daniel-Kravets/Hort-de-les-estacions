// ===== VEU I CARGOLET =====
// Aquest fitxer el carreguen totes les pàgines.

// Llegeix un text en veu alta amb la veu catalana del navegador.
// Retorna una promesa que acaba quan ha acabat de parlar.
function parlar(text, segonIntent) {
    return new Promise(function (acabar) {
        // Alguns navegadors carreguen les veus una mica tard: si encara no hi són, esperem mig segon i ho tornem a provar un cop
        if (speechSynthesis.getVoices().length == 0 && !segonIntent) {
            setTimeout(function () { parlar(text, true).then(acabar); }, 500);
            return;
        }
        // Busquem una veu en català. Si no n'hi ha, no parlem (una veu castellana confondria els infants)
        let veu = speechSynthesis.getVoices().find(v => v.lang.toLowerCase().startsWith("ca"));
        if (!veu) {
            console.warn("No hi ha veu catalana:", text);
            acabar();
            return;
        }
        speechSynthesis.cancel();                        // talla el que estigués dient abans
        let frase = new SpeechSynthesisUtterance(text.toLowerCase());
        frase.voice = veu;
        frase.lang = veu.lang;
        frase.rate = 0.85;                               // una mica més lent, per als petits
        frase.onend = acabar;
        frase.onerror = acabar;
        speechSynthesis.speak(frase);
    });
}

// Fa saltar en Cargolet (o qualsevol imatge) amb l'animació "salta" del CSS
function saltar(imatge) {
    imatge.classList.remove("salta");
    void imatge.offsetWidth;                             // truc per reiniciar l'animació
    imatge.classList.add("salta");
}
