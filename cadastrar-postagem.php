<?php
session_start();
require ('conexao.php');
require ('config.php');
require ('config-postagem.php');
$logado = @$_SESSION["logado"];

paginaRestrita(@$_SESSION['logado'], "login.php", "Você precisa estar logado para acessar essa página.");
verificaMensagem();

$titulo = @$_POST['titulo'];
$descricao = @$_POST['descricao'];
$ID_Usuario = @$_SESSION['ID'];

echo criarTopo($logado);

echo criaFormularioPostagem($titulo, $descricao, $ID_Usuario, $conn);

echo criarRodape();
mysqli_close($conn);
?>