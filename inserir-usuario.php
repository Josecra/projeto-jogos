<?php
session_start();
require('conexao.php');
require('config.php');
require('config-usuario.php');

$email = $_POST['email'];
$senha = $_POST['senha'];

if(inserirUsuario($email, $senha, $conn)){
    header("Location: listar-usuarios.php?mensagem=Usuario cadastrado com sucesso");

} else {
    echo "Erro ao cadastrar usuário: " . mysqli_error($conn);
}

mysqli_close($conn);
?>