<?php
// ===== FUNCIONS COMUNES =====
// Totes les pàgines fan include d'aquest fitxer.
// La "base de dades" són fitxers JSON dins la carpeta dades/

date_default_timezone_set("Europe/Madrid");   // hora d'aquí per a les dates de l'historial
session_start();   // la sessió guarda qui juga ($_SESSION["alumne"]) o quin docent ha entrat ($_SESSION["docent"])

// Preus per fer créixer un bancal: de terra a brot, de brot a planta i de planta a fruit
const PREUS = [3, 5, 8];

// Dibuix de cada fase d'un bancal (0 terra, 1 brot, 2 planta, 3 fruit)
const FASES = ["🟫", "🌱", "🌿"];
const FRUITS = ["carbassa" => "🎃", "pastanaga" => "🥕", "col" => "🥦", "enciam" => "🥬", "remolatxa" => "🍠"];

// Llegeix un fitxer JSON i el retorna com a array de PHP
function llegir($fitxer) {
    return json_decode(file_get_contents(__DIR__ . "/dades/" . $fitxer), true);
}

// Guarda un array de PHP dins un fitxer JSON
function guardar($fitxer, $dades) {
    file_put_contents(__DIR__ . "/dades/" . $fitxer, json_encode($dades, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Retorna l'estació (món) amb aquest id: tardor, hivern...
function mon($id) {
    foreach (llegir("mons.json")["mons"] as $m) {
        if ($m["id"] == $id) return $m;
    }
    return null;
}

// Retorna una classe (I3, I4, I5) amb la llista dels seus alumnes
function grup($id) {
    foreach (llegir("grups.json")["grups"] as $g) {
        if ($g["id"] == $id) return $g;
    }
    return null;
}

// URL de la imatge d'un pictograma d'ARASAAC a partir del seu número
function picto($id, $mida = 300) {
    return "https://static.arasaac.org/pictograms/$id/{$id}_$mida.png";
}

// Partida d'un alumne (el seu progrés). Si encara no ha jugat mai, en retorna una de buida
function partida($idAlumne) {
    // Només acceptem ids com "alumne-007", així ningú pot llegir altres fitxers del servidor
    if (!preg_match('/^alumne-\d{3}$/', $idAlumne)) die("Alumne no vàlid");
    $fitxer = __DIR__ . "/dades/partides/$idAlumne.json";
    if (file_exists($fitxer)) return json_decode(file_get_contents($fitxer), true);
    return ["llavors" => 0, "bancals" => [], "millores" => [], "estrelles" => [], "historial" => []];
}

// Guarda la partida d'un alumne al seu fitxer
function guardarPartida($idAlumne, $partida) {
    guardar("partides/$idAlumne.json", $partida);
}

// Percentatge de l'hort completat: fases dels 5 bancals + coses comprades a la botiga
function percentatgeHort($partida, $mon) {
    $total = count($mon["hort"]["bancals"]) * 3 + count($mon["botiga"]);
    $fet = array_sum($partida["bancals"]) + count($partida["millores"]);
    return round($fet / $total * 100);
}

// Si no hi ha cap alumne jugant, torna a l'inici
function nomesAlumnes() {
    if (!isset($_SESSION["alumne"])) {
        header("Location: index.php");
        exit;
    }
}

// Principi de l'HTML de totes les pàgines.
// $tornar = pàgina on va el botó TORNAR, $ajuda = el que diu la veu quan toquen "?"
function capcalera($titol, $tornar = "", $ajuda = "") {
    ?>
    <!DOCTYPE html>
    <html lang="ca">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>L'Hort de les Estacions</title>
        <link rel="stylesheet" href="css/estil.css">
        <script src="js/veu.js"></script>
    </head>
    <body>
    <header class="capcalera">
        <?php if ($tornar) { ?>
            <a class="boto suau" href="<?= $tornar ?>">❮ TORNAR</a>
        <?php } ?>
        <p class="titol"><?= $titol ?></p>
        <?php if (isset($_SESSION["alumne"])) {
            // Llavors i animal de l'alumne que està jugant
            $p = partida($_SESSION["alumne"]["id"]); ?>
            <span class="llavors">🌰 <?= $p["llavors"] ?></span>
            <img class="avatar" src="<?= picto($_SESSION["alumne"]["avatar"]["pictograma"]) ?>" alt="">
        <?php } ?>
        <?php if ($ajuda) { ?>
            <button class="boto ajuda" onclick="parlar('<?= addslashes($ajuda) ?>')">?</button>
        <?php } ?>
    </header>
    <main>
    <?php
}

// Final de l'HTML de totes les pàgines
function peu() {
    echo "</main></body></html>";
}
