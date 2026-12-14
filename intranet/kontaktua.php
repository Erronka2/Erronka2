<?php require __DIR__ . '/babestu.php'; ?>
<!DOCTYPE html>
<html lang="eu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Orbis Intranet - Kontaktua</title>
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
<a href="kontaktua.php" class="activo">Kontaktua</a>
  <a href="iruzkinak.php">Iruzkinak</a>
<a href="kudeaketa.php">Kudeaketa</a>
<a href="http://192.168.10.70:8081/" target="_blank">GLPI</a>
<a href="logout.php">Saioa itxi</a>
</nav>
<main>
<h2>Kontaktua</h2>
<div class="grid">
<div class="card">
<h3>IT zerbitzua</h3>
<p>Posta elektronikoa: it@orbis.example</p>
<p>Telefonoa: 943 000 000</p>
</div>
<div class="card">
<h3>Ordutegia</h3>
<p>Astelehenetik ostiralera, 08:00etatik 15:00etara.</p>
</div>
</div>
</main>
<footer>Orbis &copy; 2026 - Barne intranet</footer>
</body>
</html>
