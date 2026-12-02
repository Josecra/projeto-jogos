<?php
include('config-postagem.php'); // ajuste para o nome exato do seu arquivo de funções

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo     = $_POST['titulo_jogo'];
    $ano        = $_POST['ano'];
    $estudio    = $_POST['estudio'];
    $plataforma = $_POST['plataforma'];
    $status     = $_POST['status'];
    $nota       = $_POST['nota'];
    $anotacoes  = $_POST['anotacoes'];
    $ID_Usuario = $_POST['ID_Usuario'];

    if (cadastrarPostagem($titulo, $ano, $estudio, $plataforma, $status, $nota, $anotacoes, $ID_Usuario, $conn)) {
        header("Location: listar-postagens.php");
        exit;
    } else {
        echo "Erro ao cadastrar postagem: " . mysqli_error($conn);
    }
}
?>