<?php
// Tanca la sessió del docent i torna a l'inici
include "funcions.php";
session_destroy();
header("Location: index.php");
