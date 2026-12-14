<?php
require __DIR__ . '/babestu.php';
require __DIR__ . '/konexioa.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    $stmt = $db->prepare('DELETE FROM iruzkinak WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: kudeaketa.php');
    exit;
}

$emaitza = $db->query('SELECT id, egilea, testua, data FROM iruzkinak ORDER BY data DESC');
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
<table>
<tr><th>Egilea</th><th>Iruzkina</th><th>Data</th><th></th></tr>
<?php while ($ir = $emaitza->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($ir['egilea']) ?></td>
<td><?= nl2br(htmlspecialchars($ir['testua'])) ?></td>
<td><?= htmlspecialchars($ir['data']) ?></td>
<td>
<form method="post" onsubmit="return confirm('Ziur zaude iruzkin hau ezabatu nahi duzula?')">
<input type="hidden" name="id" value="<?= (int) $ir['id'] ?>">
<button type="submit" class="ezabatu">Ezabatu</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
</main>
<footer>Orbis &copy; 2026 - Barne intranet</footer>
</body>
</html>
