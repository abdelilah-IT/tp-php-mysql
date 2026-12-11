<!doctype html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>TP PHP &amp; MySQL</title><link rel="stylesheet" href="style.css">
<h1>TP PHP &amp; MySQL</h1><ul>
<?php foreach (glob('tp*', GLOB_ONLYDIR) as $d) echo "<li><a href=\"$d/index.php\">$d</a>"; ?>
</ul>
