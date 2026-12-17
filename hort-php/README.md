# L'Hort de les Estacions (versió PHP)

Serious game per a infantil (I3, I4, I5). Projecte MP0492 · DAW · Daniel Kravets i Adrià Patricio.

Versió simplificada: **PHP + JavaScript**, sense Node ni frameworks. Les dades són fitxers JSON.

## Com s'executa

Amb XAMPP: copia la carpeta a `htdocs/` i obre http://localhost/hort-php

O bé, sense XAMPP, des de la carpeta del projecte:

```
php -S localhost:8000
```

i obre http://localhost:8000

La veu llegeix en català: millor amb **Microsoft Edge** (ja porta veus catalanes).

## Què fa cada fitxer

| Fitxer | Què és |
| --- | --- |
| `funcions.php` | Funcions comunes: llegir/guardar JSON, partida de l'alumne, capçalera i peu de l'HTML |
| `index.php` | 1 · Inici |
| `classe.php` | 2 · Tria la classe |
| `alumnes.php` | 3 · Qui ets? (guarda l'alumne a la sessió) |
| `mapa.php` | 4 · Mapa d'estacions |
| `hort.php` | 5 · L'hort: fer créixer bancals amb llavors |
| `activitats.php` | 6 · Llista de minijocs |
| `joc.php` | 7 · Pàgina d'un minijoc (el joc el fa `js/joc.js`) |
| `resultats.php` | 8 · Guarda el resultat i mostra estrelles i llavors |
| `botiga.php` | 9 · Botiga de l'hort |
| `login.php` / `logout.php` | 10 · Accés docent |
| `panell.php` | 11 · Panell docent: taula, historial, reiniciar i CSV |
| `js/veu.js` | Veu en català i salt d'en Cargolet |
| `js/joc.js` | Els 5 minijocs |
| `css/estil.css` | Tots els estils |
| `dades/` | `mons.json` (estacions i activitats), `grups.json` (alumnes), `docents.json`, `partides/` (una per alumne) |

## Usuaris docents de prova

Contrasenya de tots: **hort2026** → `mestra.i3`, `mestra.i4`, `mestra.i5`, `coordinacio` (veu les 3 classes).

Per canviar una contrasenya, genera el hash i enganxa'l a `dades/docents.json`:

```
php -r "echo password_hash('novaContrasenya', PASSWORD_DEFAULT);"
```

## Crèdits

Pictogrames: Sergio Palao. Origen: ARASAAC (https://arasaac.org). Llicència: CC BY-NC-SA. Propietat: Govern d'Aragó.
