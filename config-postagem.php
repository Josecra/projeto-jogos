<?php
include('conexao.php');

function cadastrarPostagem($titulo, $ano, $estudio, $plataforma, $status, $nota, $anotacoes, $ID_Usuario, $conn) {
    $sql = "INSERT INTO `acervo_usuario` (`ID`, `titulo_jogo`, `ano`, `estudio`, `plataforma`, `status`, `nota`, `anotacoes`, `ID_Usuario`) VALUES (NULL, '$titulo', '$ano', '$estudio', '$plataforma', '$status', '$nota', '$imagem', '$anotacoes', '$ID_Usuario');";

    $resultado = mysqli_query($conn, $sql);

    return $resultado;
}

function deletarPostagem($id, $conn) {
    $sql = "DELETE FROM `acervo_usuario` WHERE `acervo_usuario`.`ID` = $id;";

    $resultado = mysqli_query($conn, $sql);

    return $resultado;
}

function listarPostagem($conn) {
    $html = "";
    $sql = "SELECT * FROM `acervo_usuario`";

    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $html .= '<main class="container py-4">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';

        while ($dados = mysqli_fetch_assoc($resultado)) {
            $html .= '<div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">' . $dados["titulo_jogo"] . '</h5>
                        <p class="card-text"><strong>Ano:</strong> ' . $dados["ano"] . '</p>
                        <p class="card-text"><strong>Estúdio:</strong> ' . $dados["estudio"] . '</p>
                        <p class="card-text"><strong>Plataforma:</strong> ' . $dados["plataforma"] . '</p>
                        <p class="card-text"><strong>Status:</strong> ' . $dados["status"] . '</p>
                        <p class="card-text"><strong>Nota:</strong> ' . $dados["nota"] . '</p>
                        <p class="card-text">' . $dados["anotacoes"] . '</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small>ID: ' . $dados["ID"] . ' | Usuário: ' . $dados["ID_Usuario"] . '</small>
                        <div>
                            <a href="editar-postagem.php?id=' . $dados["ID"] . '" class="btn btn-sm btn-warning">Editar</a>
                            <a href="deletar-postagem.php?id=' . $dados["ID"] . '" class="btn btn-sm btn-danger">Deletar</a>
                        </div>
                    </div>
                </div>
            </div>';
        }

        $html .= '</div></main>';
    } else {
        $html .= "Nao tem registro";
    }

    return $html;
}

function editarPostagem($id, $titulo, $ano, $estudio, $plataforma, $status, $nota, $anotacoes, $ID_Usuario, $conn) {
    $sql = "UPDATE `acervo_usuario` SET `titulo_jogo` = '$titulo', `ano` = '$ano', `estudio` = '$estudio', `plataforma` = '$plataforma', `status` = '$status', `nota` = '$nota', `anotacoes` = '$anotacoes', `ID_Usuario` = '$ID_Usuario' WHERE `acervo_usuario`.`ID` = $id;";

    $resultado = mysqli_query($conn, $sql);

    return $resultado;
}

function criaFormularioPostagem() {
    return '<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cadastrar Postagem — GameVault</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="assets/css/catalogo.css" />
  <style>
    .card input,
    .card select,
    .card textarea {
      color: #212529 !important;
      background-color: #ffffff !important;
    }
    .card select option {
      color: #212529 !important;
      background-color: #ffffff !important;
    }
    .card ::placeholder {
      color: #6c757d !important;
      opacity: 1;
    }
  </style>
</head>
<body class="bg-dark text-dark d-flex flex-column min-vh-100 hero-glow">

  <main class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-9 col-lg-7 col-xl-6">
        <div class="card bg-white text-dark border-secondary-subtle rounded-4 shadow-lg">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <div class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3 mb-3 text-dark" style="width: 48px; height: 48px;">
                <i class="bi bi-joystick fs-4"></i>
              </div>
              <h1 class="h4 fw-bold text-dark mb-1">Nova Postagem</h1>
              <p class="small text-secondary mb-0">Adicione um novo jogo ao seu acervo no GameVault</p>
            </div>

            <form method="POST" action="cadastrar-postagem.php" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="titulo_jogo" class="form-label small text-dark fw-semibold">Título do Jogo</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-secondary-subtle text-dark">
                    <i class="bi bi-controller"></i>
                  </span>
                  <input
                    type="text"
                    id="titulo_jogo"
                    name="titulo_jogo"
                    class="form-control bg-white text-dark border-secondary-subtle"
                    placeholder="Ex: Grand Theft Auto VI"
                    required
                  />
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-4">
                  <label for="ano" class="form-label small text-dark fw-semibold">Ano</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-calendar-event"></i>
                    </span>
                    <input
                      type="number"
                      id="ano"
                      name="ano"
                      min="1950"
                      max="2100"
                      class="form-control bg-white text-dark border-secondary-subtle"
                      placeholder="2026"
                      required
                    />
                  </div>
                </div>

                <div class="col-12 col-sm-8">
                  <label for="estudio" class="form-label small text-dark fw-semibold">Estúdio</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-building"></i>
                    </span>
                    <input
                      type="text"
                      id="estudio"
                      name="estudio"
                      class="form-control bg-white text-dark border-secondary-subtle"
                      placeholder="Ex: Rockstar Games"
                      required
                    />
                  </div>
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-5">
                  <label for="plataforma" class="form-label small text-dark fw-semibold">Plataforma</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-pc-display"></i>
                    </span>
                    <select
                      id="plataforma"
                      name="plataforma"
                      class="form-select bg-white text-dark border-secondary-subtle"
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
                  <label for="status" class="form-label small text-dark fw-semibold">Status</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-flag"></i>
                    </span>
                    <select
                      id="status"
                      name="status"
                      class="form-select bg-white text-dark border-secondary-subtle"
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
                  <label for="nota" class="form-label small text-dark fw-semibold">Nota (0–10)</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    <input
                      type="number"
                      id="nota"
                      name="nota"
                      step="0.1"
                      min="0"
                      max="10"
                      class="form-control bg-white text-dark border-secondary-subtle"
                      placeholder="9.5"
                      required
                    />
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <label for="ID_Usuario" class="form-label small text-dark fw-semibold">ID do Usuário</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-secondary-subtle text-dark">
                    <i class="bi bi-person"></i>
                  </span>
                  <input
                    type="number"
                    id="ID_Usuario"
                    name="ID_Usuario"
                    class="form-control bg-white text-dark border-secondary-subtle"
                    placeholder="Ex: 1"
                    required
                  />
                </div>
              </div>

              <div class="mb-4">
                <label for="anotacoes" class="form-label small text-dark fw-semibold">Anotações</label>
                <textarea
                  id="anotacoes"
                  name="anotacoes"
                  rows="4"
                  class="form-control bg-white text-dark border-secondary-subtle"
                  placeholder="Escreva suas impressões, progresso, dicas ou detalhes do jogo..."
                  required
                ></textarea>
              </div>

              <div class="d-grid gap-2">
                <button href="listar-postagens.php" type="submit" class="btn btn-primary fw-semibold py-2">
                  Publicar Postagem <i class="bi bi-check-lg ms-1"></i>
                </button>
                <a href="perfil.php" class="btn btn-outline-secondary text-dark btn-sm py-2">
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

function criaFormularioEdicaoPostagem($id, $titulo, $ano, $estudio, $plataforma, $status, $nota, $anotacoes, $ID_Usuario) {
    return '<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Editar Postagem — GameVault</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="assets/css/catalogo.css" />
  <style>
    .card input,
    .card select,
    .card textarea {
      color: #212529 !important;
      background-color: #ffffff !important;
    }
    .card select option {
      color: #212529 !important;
      background-color: #ffffff !important;
    }
    .card ::placeholder {
      color: #6c757d !important;
      opacity: 1;
    }
  </style>
</head>
<body class="bg-dark text-dark d-flex flex-column min-vh-100 hero-glow">

  <main class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-9 col-lg-7 col-xl-6">
        <div class="card bg-white text-dark border-secondary-subtle rounded-4 shadow-lg">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <div class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3 mb-3 text-dark" style="width: 48px; height: 48px;">
                <i class="bi bi-joystick fs-4"></i>
              </div>
              <h1 class="h4 fw-bold text-dark mb-1">Editar Postagem</h1>
              <p class="small text-secondary mb-0">Atualize os dados do jogo no seu acervo no GameVault</p>
            </div>

            <form method="POST" action="editar-postagem.php" enctype="multipart/form-data">
              <input type="hidden" name="id" value="' . $id . '" />

              <div class="mb-3">
                <label for="titulo_jogo" class="form-label small text-dark fw-semibold">Título do Jogo</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-secondary-subtle text-dark">
                    <i class="bi bi-controller"></i>
                  </span>
                  <input
                    type="text"
                    id="titulo_jogo"
                    name="titulo_jogo"
                    value="' . $titulo . '"
                    class="form-control bg-white text-dark border-secondary-subtle"
                    placeholder="Ex: Grand Theft Auto VI"
                    required
                  />
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-4">
                  <label for="ano" class="form-label small text-dark fw-semibold">Ano</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-calendar-event"></i>
                    </span>
                    <input
                      type="number"
                      id="ano"
                      name="ano"
                      value="' . $ano . '"
                      min="1950"
                      max="2100"
                      class="form-control bg-white text-dark border-secondary-subtle"
                      placeholder="2026"
                      required
                    />
                  </div>
                </div>

                <div class="col-12 col-sm-8">
                  <label for="estudio" class="form-label small text-dark fw-semibold">Estúdio</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-building"></i>
                    </span>
                    <input
                      type="text"
                      id="estudio"
                      name="estudio"
                      value="' . $estudio . '"
                      class="form-control bg-white text-dark border-secondary-subtle"
                      placeholder="Ex: Rockstar Games"
                      required
                    />
                  </div>
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-5">
                  <label for="plataforma" class="form-label small text-dark fw-semibold">Plataforma</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-pc-display"></i>
                    </span>
                    <select
                      id="plataforma"
                      name="plataforma"
                      class="form-select bg-white text-dark border-secondary-subtle"
                      required
                    >
                      <option value="">Selecione...</option>
                      <option value="PC"' . ($plataforma === 'PC' ? ' selected' : '') . '>PC</option>
                      <option value="PlayStation 5"' . ($plataforma === 'PlayStation 5' ? ' selected' : '') . '>PlayStation 5</option>
                      <option value="PlayStation 4"' . ($plataforma === 'PlayStation 4' ? ' selected' : '') . '>PlayStation 4</option>
                      <option value="Xbox Series X|S"' . ($plataforma === 'Xbox Series X|S' ? ' selected' : '') . '>Xbox Series X|S</option>
                      <option value="Nintendo Switch"' . ($plataforma === 'Nintendo Switch' ? ' selected' : '') . '>Nintendo Switch</option>
                      <option value="Mobile"' . ($plataforma === 'Mobile' ? ' selected' : '') . '>Mobile</option>
                    </select>
                  </div>
                </div>

                <div class="col-12 col-sm-4">
                  <label for="status" class="form-label small text-dark fw-semibold">Status</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-flag"></i>
                    </span>
                    <select
                      id="status"
                      name="status"
                      class="form-select bg-white text-dark border-secondary-subtle"
                      required
                    >
                      <option value="">Selecione...</option>
                      <option value="Jogando"' . ($status === 'Jogando' ? ' selected' : '') . '>Jogando</option>
                      <option value="Zerado"' . ($status === 'Zerado' ? ' selected' : '') . '>Zerado</option>
                      <option value="Na fila"' . ($status === 'Na fila' ? ' selected' : '') . '>Na fila</option>
                      <option value="Pausado"' . ($status === 'Pausado' ? ' selected' : '') . '>Pausado</option>
                      <option value="Dropado"' . ($status === 'Dropado' ? ' selected' : '') . '>Dropado</option>
                    </select>
                  </div>
                </div>

                <div class="col-12 col-sm-3">
                  <label for="nota" class="form-label small text-dark fw-semibold">Nota (0–10)</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-secondary-subtle text-dark">
                      <i class="bi bi-star-fill text-warning"></i>
                    </span>
                    <input
                      type="number"
                      id="nota"
                      name="nota"
                      value="' . $nota . '"
                      step="0.1"
                      min="0"
                      max="10"
                      class="form-control bg-white text-dark border-secondary-subtle"
                      placeholder="9.5"
                      required
                    />
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <label for="ID_Usuario" class="form-label small text-dark fw-semibold">ID do Usuário</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-secondary-subtle text-dark">
                    <i class="bi bi-person"></i>
                  </span>
                  <input
                    type="number"
                    id="ID_Usuario"
                    name="ID_Usuario"
                    value="' . $ID_Usuario . '"
                    class="form-control bg-white text-dark border-secondary-subtle"
                    placeholder="Ex: 1"
                    required
                  />
                </div>
              </div>

              <div class="mb-4">
                <label for="anotacoes" class="form-label small text-dark fw-semibold">Anotações</label>
                <textarea
                  id="anotacoes"
                  name="anotacoes"
                  rows="4"
                  class="form-control bg-white text-dark border-secondary-subtle"
                  placeholder="Escreva suas impressões, progresso, dicas ou detalhes do jogo..."
                  required
                >' . $anotacoes . '</textarea>
              </div>

              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary fw-semibold py-2">
                  Salvar Alterações <i class="bi bi-check-lg ms-1"></i>
                </button>
                <a href="listar-postagens.php" class="btn btn-outline-secondary text-dark btn-sm py-2">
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


