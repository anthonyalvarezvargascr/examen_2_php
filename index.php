<?php
session_start();

if (isset($_SESSION['usuario_autenticado']) && $_SESSION['usuario_autenticado'] === true) {
    header('Location: dashboard.html');
    exit();
}

header('Location: admin_auth.html');
exit();
?>