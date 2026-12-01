<?php
session_start();
require ('conexao.php');
require ('config.php');
require ('config-postagem.php');
$logado = @$_SESSION["logado"];

paginaRestrita(@$_SESSION['logado'], "login.php", "Você precisa estar logado para acessar essa página.");
verificaMensagem();

$titulo = @$_POST['titulo'];
$ano = @$_POST['ano'];
$estudio = @$_POST['estudio'];
$plataforma = @$_POST['plataforma'];
$status = @$_POST['status'];
$nota = @$_POST['nota'];
$imagem = @$_POST['imagem'];
$anotacoes = @$_POST['anotacoes'];
$ID_Usuario = @$_SESSION['ID'];

echo criarTopo($logado);


?>