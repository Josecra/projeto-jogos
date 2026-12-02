<?php
session_start();
require ('conexao.php');
require ('config.php');
require ('config-postagem.php');
$logado = @$_SESSION['logado'];

paginaRestrita(@$_SESSION['logado'], "login.php", "Você precisa estar logado para acessar essa página.");
echo criarTopo($logado);

$titulo = @$_POST['titulo'];
$ano = @$_POST['ano'];
$estudio = @$_POST['estudio'];
$plataforma = @$_POST['plataforma'];
$status = @$_POST['status'];
$nota = @$_POST['nota'];
$anotacoes = @$_POST['anotacoes'];
$ID_Usuario = @$_SESSION['id'];

if(criaFormularioEdicaoPostagem($titulo, $ano, $estudio, $plataforma, $status, $nota, $anotacoes, $ID_Usuario, $conn)) {
    header("Location: listar-postagens.php?tipo=1&mensagem=Edição realizada com sucesso");
} else {
    header("Location: editar-postagem.php?tipo=0&mensagem=Erro ao editar postagem");
}

mysqli_close($conn);
?>