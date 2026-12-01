<?php
session_start();
require ('conexao.php');
require ('config.php');
require ('config-usuario.php');

echo criarTopo(@$_SESSION["logado"]);
verificaMensagem();
echo criaFormularioCadastro("inserir-usuario.php", "email", "senha");

mysqli_close($conn);
?>