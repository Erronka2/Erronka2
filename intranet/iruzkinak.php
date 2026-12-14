<?php
require __DIR__ . '/babestu.php';

require __DIR__ . "/konexioa.php";
$db->set_charset('utf8mb4');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['testua'] ?? '') !== '') {
    $stmt = $db->prepare('INSERT INTO iruzkinak (egilea, testua) VALUES (?, ?)');
    $stmt->bind_param('ss', $_SESSION['izena'], $_POST['testua']);
    $stmt->execute();
    header('Location: iruzkinak.php');
    exit;
}

$emaitza = $db->query('SELECT egilea, testua, data FROM iruzkinak ORDER BY data DESC');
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
<form method="post" class="iruzkin-form">
<textarea name="testua" rows="3" required></textarea>
<button type="submit">Bidali</button>
</form>
</div>

<?php while ($ir = $emaitza->fetch_assoc()): ?>
<div class="card iruzkina">
<h3><?= htmlspecialchars($ir['egilea']) ?> <small><?= htmlspecialchars($ir['data']) ?></small></h3>
<p><?= nl2br(htmlspecialchars($ir['testua'])) ?></p>
</div>
<?php endwhile; ?>
</main>
<footer>Orbis &copy; 2026 - Barne intranet</footer>
</body>
</html>
