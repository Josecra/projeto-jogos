<?php
session_start();
require('config.php');
require('conexao.php');
require('config-postagem.php');
$logado = @$_SESSION["logado"];

verificaMensagem();
paginaRestrita(@$_SESSION['logado'], "login.php", "Você precisa estar logado para acessar essa página.");

$id = $_GET["id"];
$resultado = deletarPostagem($id, $conn);

if ($resultado) {
    header("Location: listar-postagens.php?tipo=1&mensagem=Deleção da Postagem id [$id] realizada com sucesso!");
} else {
    header("Location: listar-postagens.php?tipo=0&mensagem=Erro durante a deleção: " . mysqli_error($conn));
}

mysqli_close($conn);
?>