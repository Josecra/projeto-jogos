<?php
session_start();
require("config.php");
require("conexao.php");
require("config-postagem.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "login.php", "Necessário ter acesso para cadastrar postagem.");

$titulo = @$_POST['titulo'];
$ano = @$_POST['ano'];
$estudio = @$_POST['estudio'];
$plataforma = @$_POST['plataforma'];
$status = @$_POST['status'];
$nota = @$_POST['nota'];
$imagem = @$_POST['imagem'];
$anotacoes = @$_POST['anotacoes'];
$ID_Usuario = @$_SESSION['id'];

if (cadastrarPostagem($titulo, $ano, $estudio, $plataforma, $status, $nota, $imagem, $anotacoes, $ID_Usuario, $conn)) {
    header("Location: listar-postagens.php?tipo=1&mensagem=Postagem cadastrada com sucesso");
} else {
    header("Location: cadastrar-postagem.php?tipo=0&mensagem=Erro no cadastro da postagem: " . mysqli_error($conn));
}

mysqli_close($conn);
?>