<?php
require __DIR__ . '/babestu.php';
?>
<!DOCTYPE html>
<html lang="eu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Orbis Intranet - Iruzkinak</title>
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
<a href="iruzkinak.php" class="activo">Iruzkinak</a>
<a href="kudeaketa.php">Kudeaketa</a>
<a href="http://192.168.10.70:8081/" target="_blank">GLPI</a>
<a href="logout.php">Saioa itxi</a>
</nav>
<main>
<h2>Iruzkinak</h2>

<div class="card">
<h3>Iruzkin berria</h3>
<form id="iruzkin-form" class="iruzkin-form">
<textarea name="testua" rows="3" required></textarea>
<button type="submit">Bidali</button>
</form>
<p id="mezua"></p>
</div>

<div id="iruzkin-zerrenda"></div>
</main>
<footer>Orbis &copy; 2026 - Barne intranet</footer>
<script src="js/app.js"></script>
</body>
</html>
