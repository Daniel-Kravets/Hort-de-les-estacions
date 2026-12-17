<?php
// ===== PANTALLA 8: RESULTATS =====
include "funcions.php";
nomesAlumnes();

// 1) Arriba el formulari del joc (POST): guardem el resultat a la partida
if (isset($_POST["act"])) {
    $id = $_SESSION["alumne"]["id"];
    $partida = partida($id);
    $act = $_POST["act"];
    $errors = (int) $_POST["errors"];
    $llavors = min((int) $_POST["llavors"], 10);   // màxim 10 per partida (5 preguntes x 2), per si algú fa trampes
    $estrelles = $errors == 0 ? 3 : ($errors <= 2 ? 2 : 1);

    $partida["llavors"] += $llavors;
    // Ens quedem amb la millor puntuació d'aquesta activitat
    $partida["estrelles"][$act] = max($partida["estrelles"][$act] ?? 0, $estrelles);
    // Apuntem la partida a l'historial (el docent ho veu al panell)
    $partida["historial"][] = [
        "activitat" => $act, "data" => date("c"), "errors" => $errors,
        "estrelles" => $estrelles, "llavors" => $llavors, "minuts" => max(1, (int) $_POST["minuts"]),
    ];
    guardarPartida($id, $partida);

    // Redirigim amb GET: així si recarreguen la pàgina no es tornen a sumar les llavors
    header("Location: resultats.php?act=$act&e=$estrelles&l=$llavors");
    exit;
}

// 2) Mostrem el resultat
$estrelles = (int) $_GET["e"];
$llavors = (int) $_GET["l"];
$frases = [1 => "HO HAS ACONSEGUIT!", 2 => "MOLT BÉ!", 3 => "PERFECTE!"];

capcalera("", "");
?>
<h1 class="gran"><?= $frases[$estrelles] ?></h1>
<img class="cargolet salta" src="img/cargolet.svg" alt="">
<p class="estrelles"><?= str_repeat("⭐", $estrelles) . str_repeat("☆", 3 - $estrelles) ?></p>
<p class="llavors">🌰 +<?= $llavors ?></p>
<script>parlar("<?= $frases[$estrelles] ?> Has guanyat <?= $llavors ?> llavors")</script>

<a class="boto suau" href="joc.php?act=<?= htmlspecialchars($_GET["act"]) ?>">TORNAR A JUGAR</a>
<a class="boto gegant" href="hort.php">A L'HORT!</a>
<?php peu(); ?>
