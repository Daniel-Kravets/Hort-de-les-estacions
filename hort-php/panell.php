<?php
// ===== PANTALLA 11: PANELL DOCENT =====
// Taula amb el progrés de cada alumne, detall d'un alumne, reiniciar partida i descarregar CSV
include "funcions.php";

// Només hi poden entrar docents
if (!isset($_SESSION["docent"])) {
    header("Location: login.php");
    exit;
}
$docent = $_SESSION["docent"];
unset($_SESSION["alumne"]);   // al panell no hi ha cap alumne jugant
$mon = mon("tardor");

// Classe que mirem (només pot ser una de les seves)
$idGrup = $_GET["grup"] ?? $docent["grups"][0];
if (!in_array($idGrup, $docent["grups"])) die("No és la teva classe");
$alumnes = grup($idGrup)["alumnes"];

// Comprova que un alumne és d'aquesta classe
function esDeLaClasse($id, $alumnes) {
    foreach ($alumnes as $a) if ($a["id"] == $id) return true;
    return false;
}

// REINICIAR: esborra el fitxer de la partida de l'alumne
if (isset($_POST["reiniciar"]) && esDeLaClasse($_POST["reiniciar"], $alumnes)) {
    partida($_POST["reiniciar"]);   // això ja comprova que l'id té bon format
    @unlink("dades/partides/" . $_POST["reiniciar"] . ".json");
    header("Location: panell.php?grup=$idGrup");
    exit;
}

// Calculem una fila de resum per a cada alumne
$files = [];
foreach ($alumnes as $a) {
    $p = partida($a["id"]);
    $errors = array_sum(array_column($p["historial"], "errors"));
    $partides = count($p["historial"]);
    $files[] = [
        "alumne" => $a,
        "partida" => $p,
        "llavors" => $p["llavors"],
        "hort" => percentatgeHort($p, $mon),
        "partides" => $partides,
        "errors" => $errors,
        "minuts" => array_sum(array_column($p["historial"], "minuts")),
        "ultim" => $partides ? date("d/m", strtotime(end($p["historial"])["data"])) : "—",
        // A revisar: 2 partides o més i una mitjana de 3 errors o més
        "revisar" => $partides >= 2 && $errors / $partides >= 3,
    ];
}

// Estrelles en text: ★★☆
function estrelles($n) {
    return $n ? str_repeat("★", $n) . str_repeat("☆", 3 - $n) : "—";
}

// CSV: en lloc de la pàgina enviem un fitxer per descarregar (separat per ; perquè l'Excel l'obri bé)
if (isset($_GET["csv"])) {
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=progres-$idGrup.csv");
    echo "\u{FEFF}";   // BOM perquè l'Excel entengui els accents
    $capcalera = ["Alumne"];
    foreach ($mon["activitats"] as $act) $capcalera[] = $act["nom"] . " (estrelles)";
    echo implode(";", array_merge($capcalera, ["Llavors", "Hort %", "Partides", "Errors", "Minuts", "Últim dia"])) . "\r\n";
    foreach ($files as $f) {
        $linia = [$f["alumne"]["nom"]];
        foreach ($mon["activitats"] as $act) $linia[] = $f["partida"]["estrelles"][$act["id"]] ?? 0;
        echo implode(";", array_merge($linia, [$f["llavors"], $f["hort"], $f["partides"], $f["errors"], $f["minuts"], $f["ultim"]])) . "\r\n";
    }
    exit;
}

capcalera("PANELL DOCENT · " . $docent["nom"]);
?>
<p>
    <a class="boto vermell" href="logout.php">SORTIR</a>
    <!-- Un botó per cada classe del docent -->
    <?php foreach ($docent["grups"] as $g) { ?>
        <a class="boto <?= $g == $idGrup ? "" : "suau" ?>" href="panell.php?grup=<?= $g ?>"><?= $g ?></a>
    <?php } ?>
    <a class="boto ajuda" href="panell.php?grup=<?= $idGrup ?>&csv=1">DESCARREGAR CSV</a>
</p>

<!-- Taula de la classe -->
<table class="taula">
    <tr>
        <th>ALUMNE</th>
        <?php foreach ($mon["activitats"] as $act) { ?>
            <th><img src="<?= picto($act["pictograma"]) ?>" title="<?= $act["nom"] ?>" alt="<?= $act["nom"] ?>"></th>
        <?php } ?>
        <th>LLAVORS</th><th>HORT</th><th>PARTIDES</th><th>ERRORS</th><th>MINUTS</th><th>ÚLTIM DIA</th>
    </tr>
    <?php foreach ($files as $f) { ?>
        <tr class="<?= $f["revisar"] ? "revisar" : "" ?>">
            <td><a href="panell.php?grup=<?= $idGrup ?>&alumne=<?= $f["alumne"]["id"] ?>"><?= $f["alumne"]["nom"] ?></a></td>
            <?php foreach ($mon["activitats"] as $act) { ?>
                <td><?= estrelles($f["partida"]["estrelles"][$act["id"]] ?? 0) ?></td>
            <?php } ?>
            <td><?= $f["llavors"] ?></td><td><?= $f["hort"] ?>%</td><td><?= $f["partides"] ?></td>
            <td><?= $f["errors"] ?></td><td><?= $f["minuts"] ?></td><td><?= $f["ultim"] ?></td>
        </tr>
    <?php } ?>
</table>
<p>🟥 MOLTS ERRORS: CAL REVISAR · TOCA UN NOM PER VEURE EL DETALL</p>

<?php
// DETALL d'un alumne (?alumne=...): totes les partides que ha jugat, de la més nova a la més vella
if (isset($_GET["alumne"]) && esDeLaClasse($_GET["alumne"], $alumnes)) {
    $p = partida($_GET["alumne"]); ?>
    <div class="targeta">
        <h2>HISTORIAL</h2>
        <table class="taula">
            <tr><th>DIA</th><th>ACTIVITAT</th><th>ERRORS</th><th>ESTRELLES</th><th>LLAVORS</th><th>MINUTS</th></tr>
            <?php foreach (array_reverse($p["historial"]) as $h) { ?>
                <tr>
                    <td><?= date("d/m H:i", strtotime($h["data"])) ?></td><td><?= $h["activitat"] ?></td><td><?= $h["errors"] ?></td>
                    <td><?= estrelles($h["estrelles"]) ?></td><td>+<?= $h["llavors"] ?></td><td><?= $h["minuts"] ?></td>
                </tr>
            <?php } ?>
        </table>
        <!-- Reiniciar: el confirm() pregunta abans d'esborrar -->
        <form method="post" onsubmit="return confirm('Segur? Es perdran les llavors, l\'hort i l\'historial')">
            <button class="boto vermell" name="reiniciar" value="<?= $_GET["alumne"] ?>">REINICIAR PARTIDA</button>
        </form>
    </div>
<?php } ?>
<?php peu(); ?>
