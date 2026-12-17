<?php
// ===== PANTALLA 5: EL MEU HORT =====
// Els bancals creixen gastant llavors. Al MVP només hi ha la tardor.
include "funcions.php";
nomesAlumnes();

$id = $_SESSION["alumne"]["id"];
$partida = partida($id);
$mon = mon("tardor");
$missatge = "";

// Quan toquen un bancal arriba aquí amb POST: si té prou llavors, el bancal creix una fase
if (isset($_POST["bancal"])) {
    $bancal = $_POST["bancal"];
    $fase = $partida["bancals"][$bancal] ?? 0;
    if ($fase < 3 && $partida["llavors"] >= PREUS[$fase]) {
        $partida["llavors"] -= PREUS[$fase];
        $partida["bancals"][$bancal] = $fase + 1;
        guardarPartida($id, $partida);
        $missatge = "MOLT BÉ! EL TEU HORT CREIX!";
    } else if ($fase < 3) {
        $missatge = "ET FALTEN LLAVORS! JUGA PER GUANYAR-NE MÉS";
    }
}

$percent = percentatgeHort($partida, $mon);

capcalera("HORT DE TARDOR", "mapa.php", "Toca un bancal per fer-lo créixer amb llavors. Toca jugar per guanyar més llavors. A la botiga pots comprar coses per a l'hort");
?>
<?php if ($missatge) { ?>
    <p class="bafarada"><?= $missatge ?></p>
    <script>parlar("<?= $missatge ?>")</script>
<?php } ?>

<!-- Barra de progrés de l'hort -->
<div class="barra"><span style="width: <?= $percent ?>%"></span></div>
<p><?= $percent ?>% <?= $percent == 100 ? "🌸 L'HORT HA FLORIT! 🌸" : "" ?></p>

<!-- Els 5 bancals. Cada un és un formulari amb un sol botó -->
<div class="graella">
    <?php foreach ($mon["hort"]["bancals"] as $bancal) {
        $fase = $partida["bancals"][$bancal["id"]] ?? 0;
        // Dibuix: terra, brot, planta o el fruit si ja està al màxim
        $dibuix = $fase == 3 ? FRUITS[$bancal["cultiu"]] : FASES[$fase]; ?>
        <form method="post">
            <button class="targeta bancal" name="bancal" value="<?= $bancal["id"] ?>">
                <span class="emoji"><?= $dibuix ?></span>
                <?= mb_strtoupper($bancal["cultiu"]) ?><br>
                <?= $fase == 3 ? "✔" : "🌰 " . PREUS[$fase] ?>
            </button>
        </form>
    <?php } ?>
</div>

<!-- Coses comprades a la botiga -->
<p class="millores">
    <?php foreach ($mon["botiga"] as $article) {
        if (in_array($article["id"], $partida["millores"])) { ?>
            <img src="<?= picto($article["pictograma"]) ?>" alt="<?= $article["nom"] ?>">
        <?php }
    } ?>
</p>

<a class="boto gegant" href="activitats.php">JUGAR</a>
<a class="boto groc" href="botiga.php">🛒 BOTIGA</a>
<?php peu(); ?>
