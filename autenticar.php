<?php
session_start();
include('conexao.php');
include('config-usuario.php');

$email = $_POST['email'];
$senha = $_POST['senha'];
$senha_crypt = md5($senha);

$usuario = buscarLogin($email, $senha_crypt, $conn);

if($usuario != ""){
    //echo "ACERTOU E VC ESTÁ LOGADO";
    $_SESSION["logado"] = 1;
    $_SESSION["email"] = $email;
    $_SESSION["ID"] = $usuario['ID'];

    header("Location: perfil.php");
    
} else {
    //echo "ERROU";
    $_SESSION["logado"] = 0;
    $_SESSION["mensagem"] = "Errou a senha ou login";
    $_SESSION["tipo"] = 0;
    
    header("Location: login.php?mensagem=Errou a senha ou login&tipo=0");
}

?>