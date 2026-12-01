<?php
require ('config-usuario.php');

function cadastrarPostagem($titulo, $descricao, $ID_Usuario){
    global $conn;
    $sql = "INSERT INTO `acervo_usuario` (`ID`, `titulo_jogo`, `ano`, `estudio`, `plataforma`, `status`, `nota`, `imagem`, `anotacoes`, `ID_Usuario`) VALUES 
    ('NULL','$titulo','$ano','$estudio','$plataforma','$status','$nota','$imagem','$anotacoes','$ID_Usuario')";
    $postagem = mysqli_query($conn, $sql);

    return $postagem;
}

function deletarPostagem($id, $conn){
$sql = "DELETE FROM acervo_usuario WHERE `ID` = $id";

if(mysqli_query($conn, $sql)){
    header("Location: listar-postagem.php?mensagem=Postagem deletada com sucesso&tipo=1");
} else {
    echo "Erro ao deletar postagem: " . mysqli_error($conn);
}
}
?>