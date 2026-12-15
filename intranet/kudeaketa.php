<?php
require __DIR__ . '/babestu.php';
?>
<!DOCTYPE html>
<html lang="eu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Orbis Intranet - Kudeaketa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
<h1>Orbis Intranet</h1>
<span>Ongi etorri, <?= htmlspecialchars($_SESSION['izena']) ?></span>
</header>
<nav>
<a href="hasiera.php">Hasiera</a>
<a href="dokumentuak.php">Dokumentuak</a>
<a href="kontaktua.php">Kontaktua</a>
<a href="iruzkinak.php">Iruzkinak</a>
<a href="kudeaketa.php" class="activo">Kudeaketa</a>
<a href="http://192.168.10.70:8081/" target="_blank">GLPI</a>
<a href="logout.php">Saioa itxi</a>
</nav>
<main>
<h2>Iruzkinen kudeaketa</h2>
<p id="mezua"></p>
<table>
<thead>
<tr><th>Egilea</th><th>Iruzkina</th><th>Data</th><th></th></tr>
</thead>
<tbody id="kudeaketa-gorputza"></tbody>
</table>
</main>
<footer>Orbis &copy; 2026 - Barne intranet</footer>
<script src="js/app.js"></script>
</body>
</html>
