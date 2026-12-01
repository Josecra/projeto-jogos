<?php
session_start();
require('config.php');
require('conexao.php');
require('config-postagem.php');

paginaRestrita(@$_SESSION["logado"], "login.php", "Para acessar as postagens é necessário ter acesso.");

echo criarTopo(@$_SESSION["logado"]);
verificaMensagem();

echo listarPostagem($conn);
?>