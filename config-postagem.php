<?php
require ('conexao.php');
require ('config-usuario.php');

function cadastrarPostagem($titulo, $ano, $estudio, $plataforma, $status, $nota, $imagem, $anotacoes, $ID_Usuario){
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

function listarPostagem($conn){
    $html = "";
    $sql = "SELECT * FROM `acervo_usuario`";

    $resultado = mysqli_query($conn, $sql);

    if(mysqli_num_rows($resultado) > 0){
        while($row = mysqli_fetch_assoc($resultado)){
            $html .= "<tr>";
            $html .= "<td>".$row['ID']."</td>";
            $html .= "<td>".$row['titulo_jogo']."</td>";
            $html .= "<td>".$row['ano']."</td>";
            $html .= "<td>".$row['estudio']."</td>";
            $html .= "<td>".$row['plataforma']."</td>";
            $html .= "<td>".$row['status']."</td>";
            $html .= "<td>".$row['nota']."</td>";
            $html .= "<td><img src='".$row['imagem']."' width='100'></td>";
            $html .= "<td>".$row['anotacoes']."</td>";
            $html .= "<td>
                        <a href='editar-postagem.php?id=".$row['ID']."' class='btn btn-primary'>Editar</a>
                        <a href='deletar-postagem.php?id=".$row['ID']."' class='btn btn-danger'>Deletar</a>
                      </td>";
            $html .= "</tr>";
        }
    } else {
        $html = "<tr><td colspan='10'>Nenhuma postagem encontrada.</td></tr>";
    }
}

 function editarPostagem($id, $titulo, $descricao, $ID_Usuario, $conn){
    $sql = "UPDATE `acervo_usuario` SET `titulo_jogo` = '$titulo', `descricao` = '$descricao', `ID_Usuario` = '$ID_Usuario' WHERE `ID` = $id";

    if(mysqli_query($conn, $sql)){
        header("Location: listar-postagem.php?mensagem=Postagem editada com sucesso&tipo=1");
    } else {
        echo "Erro ao editar postagem: " . mysqli_error($conn);
    }
}

function criaFormularioPostagem(){
    return '<form action="inserir-postagem.php" method="POST">
        <label for="titulo">Título:</label>
        <input type="text" name="titulo" id="titulo" required><br>

        <label for="ano">Ano:</label>
        <input type="text" name="ano" id="ano" required><br>

        <label for="estudio">Estúdio:</label>
        <input type="text" name="estudio" id="estudio" required><br>

        <label for="plataforma">Plataforma:</label>
        <input type="text" name="plataforma" id="plataforma" required><br>

        <label for="status">Status:</label>
        <input type="text" name="status" id="status" required><br>

        <label for="nota">Nota:</label>
        <input type="text" name="nota" id="nota" required><br>

        <label for="imagem">Imagem (URL):</label>
        <input type="text" name="imagem" id="imagem"><br>

        <label for="anotacoes">Anotações:</label>
        <textarea name="anotacoes" id="anotacoes"></textarea><br>

        <input type="submit" value="Cadastrar Postagem">';
}

?>