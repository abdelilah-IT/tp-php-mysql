<?php require '../config.php';
if (!isset($_SESSION['user'])) redirect('login.php');
page('Espace membre');
?>
<p>Bienvenue, <?= e($_SESSION['user']['nom']) ?> (<?= e($_SESSION['user']['login']) ?>).</p>
<form method="post" action="logout.php"><?= csrf() ?><button>Se déconnecter</button></form>
