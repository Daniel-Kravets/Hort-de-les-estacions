<?php
// ===== PANTALLA 6: A QUÈ JUGUEM? =====
// Llista dels minijocs de la tardor amb les estrelles que té l'alumne a cada un
include "funcions.php";
nomesAlumnes();

$partida = partida($_SESSION["alumne"]["id"]);

capcalera("", "hort.php", "Tria un joc. Les estrelles diuen com ho has fet");
?>
<h1>A QUÈ JUGUEM?</h1>
<div class="graella">
    <?php foreach (mon("tardor")["activitats"] as $act) {
        $estrelles = $partida["estrelles"][$act["id"]] ?? 0; ?>
        <a class="targeta" href="joc.php?act=<?= $act["id"] ?>">
            <img src="<?= picto($act["pictograma"]) ?>" alt="">
            <?= mb_strtoupper($act["nom"]) ?><br>
            <?= str_repeat("⭐", $estrelles) . str_repeat("☆", 3 - $estrelles) ?>
        </a>
    <?php } ?>
</div>
<?php peu(); ?>
