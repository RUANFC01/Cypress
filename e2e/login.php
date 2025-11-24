<?php
session_start();

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';


if ($email === 'teste@teste.com' && $senha === '123456') {
    $_SESSION['logado'] = true;
    header('Location: dashboard.php');
} else {
    header('Location: index.php?erro=true');
}
exit;