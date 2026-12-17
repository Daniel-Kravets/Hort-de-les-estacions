<?php
// ===== PANTALLA 2: TRIA LA CLASSE =====
include "funcions.php";
capcalera("", "index.php", "Toca la teva classe");
?>
<h1>QUINA ÉS LA TEVA CLASSE?</h1>
<div class="graella">
    <?php foreach (["I3", "I4", "I5"] as $classe) { ?>
        <!-- Cada classe és un enllaç a la llista dels seus alumnes -->
        <a class="targeta classe" href="alumnes.php?classe=<?= $classe ?>"><?= $classe ?></a>
    <?php } ?>
</div>
<?php peu(); ?>
