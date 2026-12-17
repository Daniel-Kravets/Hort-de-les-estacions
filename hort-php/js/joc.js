// ===== MINIJOCS =====
// Fa funcionar els 5 minijocs. joc.php ens passa ACTIVITAT (dades de mons.json) i CLASSE (I3, I4 o I5).
// Tots funcionen igual: es generen 5 preguntes, es pinten una a una a #zona
// i quan l'infant toca una resposta es crida respondre(correcta, pista).


// ---------- Eines petites ----------

const zona = document.getElementById("zona");

function aleatori(min, max) { return min + Math.floor(Math.random() * (max - min + 1)); }   // número a l'atzar entre min i max
function barrejar(llista) { return [...llista].sort(() => Math.random() - 0.5); }            // desordena una llista
function esperar(ms) { return new Promise(r => setTimeout(r, ms)); }                          // pausa de ms mil·lisegons
function picto(id) { return "https://static.arasaac.org/pictograms/" + id + "/" + id + "_300.png"; }
function ambArticle(x) { return x.article.endsWith("'") ? x.article + x.nom : x.article + " " + x.nom; }   // "la poma", "l'enciam"

// En Cargolet escriu el text a la bafarada i el diu en veu alta
function dir(text) {
    document.getElementById("text").textContent = text;
    return parlar(text);
}

// Crea un botó amb aquest HTML a dins i el posa a "on". Quan el toquen, crida "accio"
function boto(on, html, accio) {
    let b = document.createElement("button");
    b.className = "opcio";
    b.innerHTML = html;
    b.onclick = () => accio(b);
    on.append(b);
    return b;
}

// Fa tremolar un botó quan la resposta és incorrecta
function malament(b) {
    b.classList.remove("malament");
    void b.offsetWidth;
    b.classList.add("malament");
}


// ---------- Els 5 minijocs ----------
// Cada minijoc té generar() (crea les preguntes) i pintar(pregunta) (la dibuixa a #zona)

const MINIJOCS = {

    // COMPTAR LLAVORS: surten unes llavors i l'infant toca el número correcte
    comptar: {
        generar() {
            let rangs = { I3: [1, 4], I4: [1, 6], I5: [3, 9] };   // més difícil com més grans
            let [min, max] = rangs[CLASSE];
            let preguntes = [];
            for (let i = 0; i < 5; i++) {
                let n = aleatori(min, max);
                let opcions = new Set([n]);                         // la bona + dues de properes, sense repetir
                while (opcions.size < 3) {
                    let altre = n + aleatori(-2, 2);
                    if (altre >= 1) opcions.add(altre);
                }
                preguntes.push({ enunciat: "Quantes llavors hi ha?", n: n, opcions: [...opcions].sort((a, b) => a - b) });
            }
            return preguntes;
        },
        pintar(p) {
            zona.innerHTML = `<p class="safata">${"🌰".repeat(p.n)}</p><div class="opcions"></div>`;
            for (let num of p.opcions) {
                boto(zona.querySelector(".opcions"), num, function (b) {
                    if (num == p.n) respondre(true);
                    else { malament(b); respondre(false, "COMPTA-LES A POC A POC!"); }
                });
            }
        },
    },

    // QUÈ CREIX A LA TARDOR? Surten 3 aliments i l'infant toca el de tardor
    triar: {
        generar() {
            let { estacio, aliments } = ACTIVITAT.contingut;
            let bons = barrejar(aliments.filter(a => a.estacio == estacio)).slice(0, 5);
            let dolents = aliments.filter(a => a.estacio != estacio);
            return bons.map(bo => ({
                enunciat: "Què creix a la " + estacio + "?",
                bo: bo,
                opcions: barrejar([bo, ...barrejar(dolents).slice(0, 2)]),
            }));
        },
        pintar(p) {
            zona.innerHTML = `<div class="opcions"></div>`;
            for (let aliment of p.opcions) {
                boto(zona.querySelector(".opcions"), `<img src="${picto(aliment.pictograma)}" alt="">${aliment.nom.toUpperCase()}`, function (b) {
                    if (aliment == p.bo) respondre(true);
                    else { malament(b); respondre(false, ambArticle(aliment).toUpperCase() + " NO ÉS DE TARDOR. BUSCA'N UNA ALTRA!"); }
                });
            }
        },
    },

    // CLASSIFICAR FRUITES: surt una fruita i l'infant toca la cistella del seu color
    classificar: {
        generar() {
            let { fruites, colors } = ACTIVITAT.contingut;
            return barrejar(fruites).slice(0, 5).map(fruita => ({
                enunciat: "Posa " + ambArticle(fruita) + " a la cistella del seu color",
                fruita: fruita,
                colors: colors,
            }));
        },
        pintar(p) {
            zona.innerHTML = `<img class="fruita" src="${picto(p.fruita.pictograma)}" alt=""><div class="opcions"></div>`;
            for (let color of p.colors) {
                let b = boto(zona.querySelector(".opcions"), `<img src="${picto(ACTIVITAT.contingut.cistella)}" alt="">`, function (b) {
                    if (color == p.fruita.color) respondre(true);
                    else { malament(b); respondre(false, "DE QUIN COLOR ÉS " + ambArticle(p.fruita).toUpperCase() + "?"); }
                });
                b.classList.add("cistella", color);   // el color de la cistella el posa el CSS
            }
        },
    },

    // REGAR I RECOLLIR: primer es tria l'eina (regadora o cistella) i després la planta
    regar: {
        generar() {
            let plantes = ACTIVITAT.contingut.plantes;
            return barrejar(plantes).slice(0, 5).map(bona => {
                let accio = Math.random() < 0.5 ? "regar" : "recollir";
                return {
                    enunciat: (accio == "regar" ? "Rega " : "Recull ") + ambArticle(bona),
                    accio: accio,
                    bona: bona,
                    plantes: barrejar([bona, ...barrejar(plantes.filter(x => x != bona)).slice(0, 2)]),
                };
            });
        },
        pintar(p) {
            zona.innerHTML = `<div class="opcions eines"></div><div class="opcions plantes"></div>`;
            let eina = null;   // l'eina que ha triat l'infant

            // 1r pas: les dues eines
            for (let [accio, pictograma] of Object.entries(ACTIVITAT.contingut.eines)) {
                boto(zona.querySelector(".eines"), `<img src="${picto(pictograma)}" alt="">${accio.toUpperCase()}`, function (b) {
                    eina = accio;
                    zona.querySelectorAll(".eines button").forEach(x => x.classList.remove("triat"));
                    b.classList.add("triat");
                });
            }
            // 2n pas: les plantes
            for (let planta of p.plantes) {
                boto(zona.querySelector(".plantes"), `<img src="${picto(planta.pictograma)}" alt="">`, function (b) {
                    if (!eina) dir("PRIMER TRIA UNA EINA!");                       // això no compta com a error
                    else if (eina == p.accio && planta == p.bona) respondre(true);
                    else if (eina != p.accio) { malament(b); respondre(false, "AQUESTA EINA NO ÉS LA BONA. AGAFA L'ALTRA!"); }
                    else { malament(b); respondre(false, "AQUESTA ÉS " + ambArticle(planta).toUpperCase() + ". BUSCA " + ambArticle(p.bona).toUpperCase() + "!"); }
                });
            }
        },
    },

    // CICLE DE LA PLANTA: la llavor ja hi és, l'infant toca BROT, PLANTA i FRUIT en ordre
    ordenar: {
        generar() {
            let { cultius, rondes } = ACTIVITAT.contingut;
            return barrejar(cultius).slice(0, rondes).map(cultiu => ({
                enunciat: "Ordena com creix " + (cultiu == "enciam" ? "l'enciam" : "la " + cultiu),
                cultiu: cultiu,
            }));
        },
        pintar(p) {
            let fruits = { carbassa: "🎃", pastanaga: "🥕", col: "🥦", enciam: "🥬", remolatxa: "🍠" };
            let fases = ["🟤<br>LLAVOR", "🌱<br>BROT", "🌿<br>PLANTA", fruits[p.cultiu] + "<br>FRUIT"];
            zona.innerHTML = `<p class="cicle"><span>${fases[0]}</span></p><div class="opcions"></div>`;
            let seguent = 1;   // la fase que toca ara

            for (let fase of barrejar([1, 2, 3])) {
                boto(zona.querySelector(".opcions"), fases[fase], function (b) {
                    if (fase == seguent) {
                        // Bé: la carta passa a la fila del cicle
                        zona.querySelector(".cicle").innerHTML += ` ➜ <span>${fases[fase]}</span>`;
                        b.remove();
                        seguent++;
                        if (seguent == 4) respondre(true);
                    } else {
                        malament(b);
                        respondre(false, "QUÈ VE DESPRÉS?");
                    }
                });
            }
        },
    },
};


// ---------- Funcionament comú de tots els minijocs ----------

const minijoc = MINIJOCS[ACTIVITAT.tipus];
const preguntes = minijoc.generar();
const llavorsInicials = parseInt(document.querySelector(".llavors").textContent.replace("🌰", ""));
const inici = Date.now();
let actual = 0;            // número de la pregunta que es veu ara
let errorsPregunta = 0;    // errors en aquesta pregunta
let errors = 0;            // errors de tota la partida
let llavors = 0;           // llavors guanyades en aquesta partida

// Pinta la pregunta actual i els punts de progrés (● fet, ○ per fer)
function mostrar() {
    errorsPregunta = 0;
    document.getElementById("progres").textContent = "●".repeat(actual) + "○".repeat(preguntes.length - actual);
    minijoc.pintar(preguntes[actual]);
    dir(preguntes[actual].enunciat);
}

// Es crida cada vegada que l'infant respon
function respondre(correcta, pista) {
    if (!correcta) {
        errorsPregunta++;
        errors++;
        dir(pista || "GAIREBÉ! TORNA-HO A PROVAR");
        return;
    }
    // Encert: 2 llavors a la primera, 1 si s'havia equivocat
    llavors += errorsPregunta == 0 ? 2 : 1;
    document.querySelector(".llavors").textContent = "🌰 " + (llavorsInicials + llavors);
    saltar(document.getElementById("cargolet"));
    zona.querySelectorAll("button").forEach(b => b.disabled = true);

    // Felicitem i passem a la següent (com a mínim 1,4 s perquè l'infant vegi l'encert)
    Promise.all([dir(["MOLT BÉ!", "MOLT BONA FEINA!", "FANTÀSTIC!"][actual % 3]), esperar(1400)]).then(function () {
        actual++;
        if (actual < preguntes.length) mostrar();
        else acabar();
    });
}

// S'han acabat les preguntes: omplim el formulari amagat i l'enviem a resultats.php
function acabar() {
    let form = document.getElementById("final");
    form.errors.value = errors;
    form.llavors.value = llavors;
    form.minuts.value = Math.round((Date.now() - inici) / 60000);
    form.submit();
}

mostrar();   // comença el joc
