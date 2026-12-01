<?php
session_start();
require("config.php");
require("conexao.php");
require("config.postagem.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "login.php", "Necessário ter acesso para cadastrar postagem.");

$titulo = $_POST["titulo"];
$descricao = $_POST["descricao"];
$ID_Usuario = $_SESSION["id"];

if (cadastrarPostagem($titulo, $descricao, $ID_Usuario, $conn)) {
    header("Location: listar-postagem.php?tipo=1&mensagem=Postagem cadastrada com sucesso");
} else {
    header("Location: cadastrar-postagem.php?tipo=0&mensagem=Erro no cadastro da postagem: " . mysqli_error($conn));
}

mysqli_close($conn);
?>