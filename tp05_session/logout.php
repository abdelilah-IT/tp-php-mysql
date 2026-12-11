<?php require '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    session_unset(); session_destroy();
    setcookie(session_name(), '', time() - 3600, '/');
}
redirect('login.php');
