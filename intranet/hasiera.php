<?php require __DIR__ . '/babestu.php'; ?>
<!DOCTYPE html>
<html lang="eu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Orbis Intranet - Hasiera</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
<h1>Orbis Intranet</h1>
<span>Ongi etorri, <?= htmlspecialchars($_SESSION['izena']) ?></span>
</header>
<nav>
<a href="hasiera.php" class="activo">Hasiera</a>
<a href="dokumentuak.php">Dokumentuak</a>
<a href="kontaktua.php">Kontaktua</a>
  <a href="iruzkinak.php">Iruzkinak</a>
<a href="kudeaketa.php">Kudeaketa</a>
<a href="http://192.168.10.70:8081/" target="_blank">GLPI</a>
<a href="logout.php">Saioa itxi</a>
</nav>
<main>
<h2>Ongi etorri Orbis intranetera</h2>
<p>Hemen langileentzako baliabideak eta enpresaren informazio garrantzitsua aurkituko dituzu.</p>
<div class="grid">
<div class="card">
<h3>Dokumentuak</h3>
<p>Kontingentzia-plana eta enpresaren barne-dokumentuak.</p>
<p><a href="dokumentuak.php">Dokumentuak ikusi</a></p>
</div>
<div class="card">
<h3>Segurtasun kopiak</h3>
<p>Webgunearen eta datuen kopia automatikoa egunero egiten da, 02:00etan.</p>
</div>
<div class="card">
<h3>Kontaktua</h3>
<p>Arazorik baduzu, jarri harremanetan IT zerbitzuarekin.</p>
<p><a href="kontaktua.php">Kontaktua ikusi</a></p>
</div>
<div class="card">
<h3>GLPI</h3>
<p>Intzidentzien eta ekipamenduaren kudeaketa.</p>
<p><a href="http://192.168.10.70:8081/" target="_blank">GLPI ireki</a></p>
</div>
</div>
</main>
<footer>Orbis &copy; 2026 - Barne intranet</footer>
</body>
</html>
