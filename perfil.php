<?php
session_start();
include 'config.php';
$logado = @$_SESSION["logado"];

paginaRestrita($logado, "perfil.php", "Hummmm estou indo pra index");

echo criarTopoHero($logado);
?>