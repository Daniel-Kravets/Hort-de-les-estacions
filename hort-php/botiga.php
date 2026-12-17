<?php
// ===== PANTALLA 9: BOTIGA =====
// Coses per a l'hort que es compren amb llavors
include "funcions.php";
nomesAlumnes();

$id = $_SESSION["alumne"]["id"];
$partida = partida($id);
$mon = mon("tardor");
$missatge = "QUÈ VOLS PER AL TEU HORT?";

// Quan toquen un article arriba aquí amb POST: el comprem si té prou llavors i encara no el té
if (isset($_POST["article"])) {
    foreach ($mon["botiga"] as $article) {
        if ($article["id"] != $_POST["article"]) continue;
        if (in_array($article["id"], $partida["millores"])) {
            $missatge = "JA ÉS TEU!";
        } else if ($partida["llavors"] < $article["preu"]) {
            $missatge = "ET FALTEN LLAVORS! JUGA PER GUANYAR-NE MÉS";
        } else {
            $partida["llavors"] -= $article["preu"];
            $partida["millores"][] = $article["id"];
            guardarPartida($id, $partida);
            $missatge = "JA ÉS AL TEU HORT!";
        }
    }
}

capcalera("BOTIGA", "hort.php", "Toca el que vulguis comprar. Ho pagues amb llavors i ho trobaràs al teu hort");
?>
<p class="bafarada"><?= $missatge ?></p>
<script>parlar("<?= $missatge ?>")</script>

<div class="graella">
    <?php foreach ($mon["botiga"] as $article) {
        $comprat = in_array($article["id"], $partida["millores"]); ?>
        <form method="post">
            <button class="targeta <?= $comprat ? "comprat" : "" ?>" name="article" value="<?= $article["id"] ?>">
                <img src="<?= picto($article["pictograma"]) ?>" alt="">
                <?= mb_strtoupper($article["nom"]) ?><br>
                <?= $comprat ? "✔ JA ÉS TEU" : "🌰 " . $article["preu"] ?>
            </button>
        </form>
    <?php } ?>
</div>
<a class="boto gegant" href="hort.php">A L'HORT!</a>
<?php peu(); ?>
