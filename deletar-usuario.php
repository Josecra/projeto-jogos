<?php
session_start();
require ('conexao.php');
require ('config.php');
require ('config-usuario.php');
$logado = @$_SESSION['logado'];

paginaRestrita(@$_SESSION['logado'], "login.php", "Você precisa estar logado para acessar essa página.");
verificaMensagem();

$id = $_GET['id'];
echo deletarUsuario($id, $conn);
?>
