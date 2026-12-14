<?php require __DIR__ . '/babestu.php'; ?>
<!DOCTYPE html>
<html lang="eu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Orbis Intranet - Dokumentuak</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
<h1>Orbis Intranet</h1>
<span>Ongi etorri, <?= htmlspecialchars($_SESSION['izena']) ?></span>
</header>
<nav>
<a href="hasiera.php">Hasiera</a>
<a href="dokumentuak.php" class="activo">Dokumentuak</a>
<a href="kontaktua.php">Kontaktua</a>
  <a href="iruzkinak.php">Iruzkinak</a>
<a href="kudeaketa.php">Kudeaketa</a>
<a href="http://192.168.10.70:8081/" target="_blank">GLPI</a>
<a href="logout.php">Saioa itxi</a>
</nav>
<main>
<h2>Dokumentuak</h2>
<table>
<thead>
<tr><th>Dokumentua</th><th>Deskribapena</th><th>Data</th></tr>
</thead>
<tbody>
<tr><td>Kontingentzia-plana</td><td>Enpresaren kontingentzia-plana eta aktiboen azterketa</td><td>2026-11</td></tr>
<tr><td>Segurtasun kopiak</td><td>WordPress-eko segurtasun kopien dokumentazioa</td><td>2026-11-26</td></tr>
</tbody>
</table>
</main>
<footer>Orbis &copy; 2026 - Barne intranet</footer>
</body>
</html>
