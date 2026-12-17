<?php
// ===== PANTALLA 3: QUI ETS? =====
include "funcions.php";

$grup = grup($_GET["classe"] ?? "");
if (!$grup) die("Aquesta classe no existeix");

// Quan l'infant toca el seu animal: el guardem a la sessió i anem al mapa
if (isset($_GET["id"])) {
    foreach ($grup["alumnes"] as $alumne) {
        if ($alumne["id"] == $_GET["id"]) {
            $alumne["classe"] = $grup["id"];
            $_SESSION["alumne"] = $alumne;
            header("Location: mapa.php");
            exit;
        }
    }
}

capcalera($grup["id"], "classe.php", "Busca el teu animal i toca'l");
?>
<h1>QUI ETS?</h1>
<div class="graella">
    <?php foreach ($grup["alumnes"] as $alumne) { ?>
        <a class="targeta" href="alumnes.php?classe=<?= $grup["id"] ?>&id=<?= $alumne["id"] ?>">
            <img src="<?= picto($alumne["avatar"]["pictograma"]) ?>" alt="<?= $alumne["avatar"]["animal"] ?>">
            <?= $alumne["nom"] ?>
        </a>
    <?php } ?>
</div>
<?php peu(); ?>
