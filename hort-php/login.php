<?php
// ===== PANTALLA 10: ACCÉS DOCENT =====
include "funcions.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Si s'ha equivocat 5 vegades, el fem esperar 1 minut
    $intents = $_SESSION["intents"] ?? 0;
    if ($intents >= 5 && time() - $_SESSION["darrerIntent"] < 60) {
        $error = "MASSA INTENTS. ESPERA UN MINUT.";
    } else {
        $usuari = strtolower(trim($_POST["usuari"]));
        foreach (llegir("docents.json")["docents"] as $docent) {
            // password_verify compara la contrasenya amb la xifrada del JSON
            if ($docent["usuari"] == $usuari && password_verify($_POST["contrasenya"], $docent["contrasenya"])) {
                $_SESSION["docent"] = $docent;
                $_SESSION["intents"] = 0;
                header("Location: panell.php");
                exit;
            }
        }
        // El mateix missatge tant si falla l'usuari com la contrasenya (així no es pot endevinar qui existeix)
        $_SESSION["intents"] = $intents + 1;
        $_SESSION["darrerIntent"] = time();
        $error = "USUARI O CONTRASENYA INCORRECTES";
    }
}

capcalera("", "index.php");
?>
<form class="targeta login" method="post">
    <h2>ACCÉS DOCENT</h2>
    <label>USUARI <input name="usuari" required></label>
    <label>CONTRASENYA <input name="contrasenya" type="password" required></label>
    <p class="error"><?= $error ?></p>
    <button class="boto">ENTRAR</button>
</form>
<?php peu(); ?>
