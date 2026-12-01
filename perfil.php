<?php
session_start();
include 'config.php';
include 'conexao.php';
include 'config-postagem.php';
$logado = @$_SESSION["logado"];

paginaRestrita($logado, "perfil.php", "Hummmm estou indo pra index");

echo criarTopoHero($logado);
echo listarPostagem($conn);
?>