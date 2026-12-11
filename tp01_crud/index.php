<?php require '../config.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)post('id'); $nom = post('nom'); $prix = filter_var(post('prix'), FILTER_VALIDATE_FLOAT);
    if (post('action') === 'supprimer') {
        db()->prepare('DELETE FROM produits WHERE id=?')->execute([$id]);
        $_SESSION['flash'] = 'Produit supprimé.'; redirect('index.php');
    }
    if ($nom === '' || mb_strlen($nom) > 100 || $prix === false || $prix < 0 || $prix > 99999999) $erreur = 'Saisissez un nom et un prix valide.';
    else {
        if ($id) db()->prepare('UPDATE produits SET nom=?, prix=? WHERE id=?')->execute([$nom, $prix, $id]);
        else db()->prepare('INSERT INTO produits (nom, prix) VALUES (?,?)')->execute([$nom, $prix]);
        $_SESSION['flash'] = $id ? 'Produit modifié.' : 'Produit ajouté.'; redirect('index.php');
    }
}
$edit = ['id' => 0, 'nom' => '', 'prix' => ''];
if (isset($_GET['edit'])) {
    $s = db()->prepare('SELECT * FROM produits WHERE id=?'); $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch() ?: $edit;
}
$q = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
$s = db()->prepare('SELECT * FROM produits WHERE nom LIKE ? ORDER BY nom'); $s->execute(["%$q%"]);
page('TP 01 : CRUD');
echo '<p class="ok">' . e($_SESSION['flash'] ?? '') . '</p><p class="err">' . e($erreur) . '</p>'; unset($_SESSION['flash']);
?>
<form method="post" action="index.php"><?= csrf() ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>">
<input name="nom" placeholder="Nom" maxlength="100" required value="<?= e($edit['nom']) ?>">
<input name="prix" type="number" step="0.01" min="0" placeholder="Prix" required value="<?= e($edit['prix']) ?>">
<button><?= $edit['id'] ? 'Enregistrer' : 'Ajouter' ?></button></form>
<form><input name="q" value="<?= e($q) ?>" placeholder="Rechercher"><button>Rechercher</button></form>
<table><tr><th>Nom<th>Prix<th>Actions</tr>
<?php foreach ($s as $p): ?><tr><td><?= e($p['nom']) ?><td><?= e($p['prix']) ?><td><a href="?edit=<?= (int)$p['id'] ?>">Modifier</a>
<form class="inline" method="post" onsubmit="return confirm('Supprimer ce produit ?')"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button name="action" value="supprimer">Supprimer</button></form></tr>
<?php endforeach ?></table>
