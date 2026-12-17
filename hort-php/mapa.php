<?php
// ===== PANTALLA 4: MAPA D'ESTACIONS =====
include "funcions.php";
nomesAlumnes();

$dibuixos = ["tardor" => "🍂", "hivern" => "❄️", "primavera" => "🌸", "estiu" => "☀️"];

capcalera("", "alumnes.php?classe=" . $_SESSION["alumne"]["classe"], "Toca la tardor. Les altres estacions arribaran aviat");
?>
<h1>TRIA UNA ESTACIÓ</h1>
<div class="graella">
    <?php foreach (llegir("mons.json")["mons"] as $mon) {
        if ($mon["disponible"]) { ?>
            <!-- Estació oberta: enllaç a l'hort -->
            <a class="targeta" href="hort.php"><span class="emoji"><?= $dibuixos[$mon["id"]] ?></span><?= mb_strtoupper($mon["nom"]) ?></a>
        <?php } else { ?>
            <!-- Estació tancada: no fa res, només diu AVIAT -->
            <button class="targeta tancada" onclick="parlar('Aviat!')"><span class="emoji"><?= $dibuixos[$mon["id"]] ?></span>🔒 AVIAT!</button>
        <?php }
    } ?>
</div>
<img class="cargolet petit" src="img/cargolet.svg" alt="">
<?php peu(); ?>
