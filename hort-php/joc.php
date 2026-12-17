<?php
// ===== PANTALLA 7: ACTIVITAT (un minijoc) =====
// PHP només prepara la pàgina. El joc en si el fa js/joc.js
include "funcions.php";
nomesAlumnes();

// Busquem l'activitat que ens demanen (?act=...)
$activitat = null;
foreach (mon("tardor")["activitats"] as $act) {
    if ($act["id"] == ($_GET["act"] ?? "")) $activitat = $act;
}
if (!$activitat) die("Aquest joc no existeix");

// Què diu la veu quan toquen "?" a cada minijoc
$ajudes = [
    "comptar" => "Compta les llavors i toca el número",
    "triar" => "Mira els tres dibuixos i toca el que creix a la tardor",
    "classificar" => "Mira de quin color és la fruita i toca la cistella del seu color",
    "regar" => "Primer tria l'eina, després toca la planta",
    "ordenar" => "La llavor ja hi és. Toca el que ve després: brot, planta i fruit",
];

capcalera(mb_strtoupper($activitat["nom"]), "activitats.php", $ajudes[$activitat["tipus"]]);
?>
<!-- Barra de preguntes (un punt per pregunta) -->
<p id="progres"></p>

<!-- En Cargolet amb la instrucció. El botó 🔊 la torna a llegir -->
<div class="instruccio">
    <img id="cargolet" class="cargolet petit" src="img/cargolet.svg" alt="">
    <p class="bafarada"><button onclick="parlar(this.nextElementSibling.textContent)">🔊</button><span id="text"></span></p>
</div>

<!-- Aquí el JavaScript hi dibuixa cada pregunta -->
<div id="zona"></div>

<!-- Formulari amagat: quan s'acaba el joc, el JavaScript l'omple i l'envia a resultats.php -->
<form id="final" method="post" action="resultats.php">
    <input type="hidden" name="act" value="<?= $activitat["id"] ?>">
    <input type="hidden" name="errors">
    <input type="hidden" name="llavors">
    <input type="hidden" name="minuts">
</form>

<script>
    // Passem les dades de PHP a JavaScript
    const ACTIVITAT = <?= json_encode($activitat, JSON_UNESCAPED_UNICODE) ?>;
    const CLASSE = "<?= $_SESSION["alumne"]["classe"] ?>";
</script>
<script src="js/joc.js"></script>
<?php peu(); ?>
