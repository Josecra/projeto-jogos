<?php
require ('config.php');
require ('config-usuario.php');

$email = @$_POST['email'];
$senha = @$_POST['senha'];

echo criarTopo();
echo criaFormularioCadastro("inserir-usuario.php", "email", "senha");

if (inserirUsuario($email, $senha, $conn)){
    header ('Location: perfil.php?mensagem=Usuario cadastrado com sucesso&tipo=1');
} else {
    header ("Location: cadastrar-usuario.php?mensagem=Erro ao cadastrar usuário&tipo=0". mysqli_error($conn));
}
echo criarRodape();
mysqli_close($conn);
?>