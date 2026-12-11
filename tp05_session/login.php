<?php require '../config.php';
// Compte de démonstration, créé si la table est vide
if (!db()->query('SELECT COUNT(*) FROM users')->fetchColumn())
    db()->prepare('INSERT INTO users (login, nom, mot_de_passe) VALUES (?,?,?)')->execute(['admin', 'Administrateur', password_hash('Admin123!', PASSWORD_DEFAULT)]);
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $s = db()->prepare('SELECT * FROM users WHERE login=?'); $s->execute([post('login')]);
    $u = $s->fetch();
    if ($u && password_verify($_POST['mdp'] ?? '', $u['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['login' => $u['login'], 'nom' => $u['nom']];
        redirect('profil.php');
    }
    $err = 'Identifiant ou mot de passe incorrect.';
}
page('TP 05 : Connexion');
?>
<p class="err"><?= e($err) ?></p><form method="post"><?= csrf() ?>
<label>Identifiant<br><input name="login" required></label><label>Mot de passe<br><input name="mdp" type="password" required></label><button>Se connecter</button></form>
