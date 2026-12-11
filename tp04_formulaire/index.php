<?php require '../config.php';
$err = []; $nom = post('nom'); $email = post('email'); $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $mdp = is_string($_POST['mdp'] ?? null) ? $_POST['mdp'] : '';
    if (!preg_match('/^[\p{L} \'-]{2,50}$/u', $nom)) $err['nom'] = '2 à 50 lettres.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err['email'] = 'Adresse e-mail invalide.';
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$/', $mdp)) $err['mdp'] = '8 caractères minimum, avec majuscule, minuscule, chiffre et symbole.';
    $ok = !$err;
}
page('TP 04 : Formulaire');
if ($ok) { echo '<p class="ok">Inscription validée.</p><p>Nom : ' . e($nom) . '<br>E-mail : ' . e($email) . '</p>'; exit; }
echo '<form method="post" novalidate>' . csrf();
foreach (['nom' => ['Nom', 'text', $nom], 'email' => ['E-mail', 'email', $email], 'mdp' => ['Mot de passe', 'password', '']] as $k => [$l, $t, $v])
    echo "<label>$l<br><input name=\"$k\" type=\"$t\" value=\"" . e($v) . '"></label><div class="err">' . e($err[$k] ?? '') . '</div>';
echo '<button>S’inscrire</button></form>';
