<?php
// ===== PANTALLA 1: INICI =====
include "funcions.php";
unset($_SESSION["alumne"]);   // si tornem a l'inici, ningú està jugant

capcalera("", "", "Toca JUGAR per començar. Al mapa tria la tardor, juga i guanya llavors per fer créixer el teu hort.");
?>
<h1 class="gran">L'HORT<br><small>DE LES ESTACIONS</small></h1>
<img class="cargolet" src="img/cargolet.svg" alt="En Cargolet" onclick="saltar(this)">
<p class="bafarada">HOLA!</p>
<a class="boto gegant" href="classe.php">JUGAR</a>
<p><a class="boto suau" href="login.php">ACCÉS DOCENT</a></p>
<?php peu(); ?>
