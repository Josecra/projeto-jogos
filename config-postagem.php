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

function criaFormularioPostagem($idUsuario = "") {
    return '<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cadastrar Postagem — GameVault</title>

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- CSS customizado -->
  <link rel="stylesheet" href="assets/css/catalogo.css" />
</head>
<body class="bg-dark text-light d-flex flex-column min-vh-100 hero-glow">

  <!-- Conteúdo Principal -->
  <main class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-9 col-lg-7 col-xl-6">
        <div class="card bg-panel border-secondary-subtle rounded-4 shadow-lg">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <div class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3 mb-3" style="width: 48px; height: 48px;">
                <i class="bi bi-joystick fs-4"></i>
              </div>
              <h1 class="h4 fw-bold text-white mb-1">Nova Postagem</h1>
              <p class="small text-secondary-custom mb-0">Adicione um novo jogo ao seu acervo no GameVault</p>
            </div>

            <form method="POST" action="cadastrar-postagem.php">
              <!-- Título do Jogo -->
              <div class="mb-3">
                <label for="titulo_jogo" class="form-label small text-secondary-custom">Título do Jogo</label>
                <div class="input-group">
                  <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                    <i class="bi bi-controller"></i>
                  </span>
                  <input
                    type="text"
                    id="titulo_jogo"
                    name="titulo_jogo"
                    class="form-control bg-input text-light border-secondary-subtle"
                    placeholder="Ex: Grand Theft Auto VI"
                    required
                  />
                </div>
              </div>

              <!-- Ano e Estúdio -->
              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-4">
                  <label for="ano" class="form-label small text-secondary-custom">Ano</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-calendar-event"></i>
                    </span>
                    <input
                      type="number"
                      id="ano"
                      name="ano"
                      min="1950"
                      max="2100"
                      class="form-control bg-input text-light border-secondary-subtle"
                      placeholder="2026"
                      required
                    />
                  </div>
                </div>

                <div class="col-12 col-sm-8">
                  <label for="estudio" class="form-label small text-secondary-custom">Estúdio</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-building"></i>
                    </span>
                    <input
                      type="text"
                      id="estudio"
                      name="estudio"
                      class="form-control bg-input text-light border-secondary-subtle"
                      placeholder="Ex: Rockstar Games"
                      required
                    />
                  </div>
                </div>
              </div>

              <!-- Plataforma, Status e Nota -->
              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-5">
                  <label for="plataforma" class="form-label small text-secondary-custom">Plataforma</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-pc-display"></i>
                    </span>
                    <select
                      id="plataforma"
                      name="plataforma"
                      class="form-select bg-input text-light border-secondary-subtle"
                      required
                    >
                      <option value="" selected disabled>Selecione...</option>
                      <option value="PC">PC</option>
                      <option value="PlayStation 5">PlayStation 5</option>
                      <option value="PlayStation 4">PlayStation 4</option>
                      <option value="Xbox Series X|S">Xbox Series X|S</option>
                      <option value="Nintendo Switch">Nintendo Switch</option>
                      <option value="Mobile">Mobile</option>
                    </select>
                  </div>
                </div>

                <div class="col-12 col-sm-4">
                  <label for="status" class="form-label small text-secondary-custom">Status</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-flag"></i>
                    </span>
                    <select
                      id="status"
                      name="status"
                      class="form-select bg-input text-light border-secondary-subtle"
                      required
                    >
                      <option value="" selected disabled>Selecione...</option>
                      <option value="Jogando">Jogando</option>
                      <option value="Zerado">Zerado</option>
                      <option value="Na fila">Na fila</option>
                      <option value="Pausado">Pausado</option>
                      <option value="Dropado">Dropado</option>
                    </select>
                  </div>
                </div>

                <div class="col-12 col-sm-3">
                  <label for="nota" class="form-label small text-secondary-custom">Nota (0–10)</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    <input
                      type="number"
                      id="nota"
                      name="nota"
                      step="0.1"
                      min="0"
                      max="10"
                      class="form-control bg-input text-light border-secondary-subtle"
                      placeholder="9.5"
                      required
                    />
                  </div>
                </div>
              </div>

              <!-- Imagem de Capa -->
              <div class="mb-3">
                <label for="imagem" class="form-label small text-secondary-custom">Imagem de Capa</label>
                <div class="input-group">
                  <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                    <i class="bi bi-image"></i>
                  </span>
                  <input
                    type="file"
                    id="imagem"
                    name="imagem"
                    accept="image/*"
                    class="form-control bg-input text-light border-secondary-subtle"
                    required
                  />
                </div>
              </div>

              <!-- ID do Usuário (caso não venha da sessão) -->
              <div class="mb-3">
                <label for="ID_Usuario" class="form-label small text-secondary-custom">ID do Usuário</label>
                <div class="input-group">
                  <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                    <i class="bi bi-person"></i>
                  </span>
                  <input
                    type="number"
                    id="ID_Usuario"
                    name="ID_Usuario"
                    value="' . htmlspecialchars((string)$idUsuario, ENT_QUOTES, 'UTF-8') . '"
                    class="form-control bg-input text-light border-secondary-subtle"
                    placeholder="Ex: 1"
                    required
                  />
                </div>
              </div>

              <!-- Anotações -->
              <div class="mb-4">
                <label for="anotacoes" class="form-label small text-secondary-custom">Anotações</label>
                <textarea
                  id="anotacoes"
                  name="anotacoes"
                  rows="4"
                  class="form-control bg-input text-light border-secondary-subtle"
                  placeholder="Escreva suas impressões, progresso, dicas ou detalhes do jogo..."
                  required
                ></textarea>
              </div>

              <!-- Botões -->
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-accent fw-semibold py-2">
                  Publicar Postagem <i class="bi bi-check-lg ms-1"></i>
                </button>
                <a href="listar-postagens.php" class="btn btn-outline-secondary text-light btn-sm py-2">
                  Cancelar
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>';
}
?>