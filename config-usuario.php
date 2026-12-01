<?php
require ('conexao.php');

function buscarUsuario($ID, $conn){
$dados = "";
$sql = 'SELECT * FROM `usuario` WHERE `ID` = '.$ID;
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
$dados = mysqli_fetch_assoc($result);

}
return $dados;
}

function buscarLogin($email, $senha, $conn){
    $dados = "";
    $sql = 'SELECT * FROM `usuario` WHERE `email` LIKE "'.$email.'" AND `senha` LIKE "'.$senha.'"';
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
    $dados = mysqli_fetch_assoc($result);

    }
    return $dados;
}

function inserirUsuario($email, $senha, $conn){
$sql = "INSERT INTO `usuario` (`ID`, `email`, `senha`) VALUES (NULL, '$email', '$senha')";
$resultado = mysqli_query($conn, $sql);

return $resultado;
}

function deletarUsuario($ID, $conn){
$sql = "DELETE FROM usuario WHERE `usuario`.`ID` = $ID";

$resultado = mysqli_query($conn, $sql);

return $resultado;
}

function editarUsuario($ID, $email, $senha, $conn){
$sql = "UPDATE `usuario` SET `ID` = '$ID', `email` = '$email', `senha` = '$senha' WHERE `usuario`.`ID` = $ID";

return mysqli_query($conn, $sql);
}

function listarUsuarios($conn){
    $sql = 'SELECT * FROM `usuario`';
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        echo '<main class="container my-auto py-5">
        <div class="row justify-content-center">
          <div class="col-12 col-lg-10 col-xl-9">
            <div class="card bg-panel border-secondary-subtle rounded-4 shadow-lg">
              <div class="card-body p-3 p-sm-4 p-md-5">
                <div class="text-center mb-4">
                  <span class="badge rounded-pill text-bg-secondary bg-opacity-50 border border-secondary mb-2">
                    Lista de Usuários
                  </span>
                  <h1 class="h4 fw-bold text-white mb-1">Usuários cadastrados</h1>
                </div>

                <div class="table-responsive rounded-3 border border-secondary-subtle">
                  <table class="table table-dark table-striped table-hover align-middle mb-0">
                    <thead>
                      <tr>
                        <th scope="col" class="py-3">ID</th>
                        <th scope="col" class="py-3">E-mail</th>
                        <th scope="col" class="py-3">Senha (Hash)</th>
                        <th scope="col" class="py-3 text-end">Ações</th>
                      </tr>
                    </thead>
                    <tbody>';

                  while($dados = mysqli_fetch_assoc($result)){
                    echo '
                    <tr>
                      <th scope="row">'.$dados['ID'].'</th>
                      <td>'.$dados['email'].'</td>
                      <td>'.md5($dados['senha']).'</td>
                      <td class="text-end text-nowrap">
                        <a href="editar-usuario.php?id='.$dados['ID'].'" class="btn btn-sm btn-outline-warning me-1" title="Editar">
                          <i class="bi bi-pencil-square"></i> Editar
                        </a>
                        <a href="deletar-usuario.php?id='.$dados['ID'].'" class="btn btn-sm btn-outline-danger" title="Deletar" onclick="return confirm(\'Tem certeza que deseja excluir este usuário?\');">
                          <i class="bi bi-trash"></i> Deletar
                        </a>
                      </td>
                    </tr>';
                  }
                  echo '</tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>';
    } else {
        echo "Nenhum usuário encontrado";
    }
}

function criaFormularioCadastro ($action, $emailUsuario, $senhaUsuario) {
   return '<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Criar Conta — GameVault</title>

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- CSS customizado -->
  <link rel="stylesheet" href="assets/css/catalogo.css" />
</head>
<body class="bg-dark text-light d-flex flex-column min-vh-100 hero-glow">

  <!-- Navbar minimalista -->
  <nav class="navbar navbar-dark bg-panel border-bottom border-secondary-subtle">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="perfil.php">
        <span class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3">
          <i class="bi bi-controller"></i>
        </span>
        <span>GameVault</span>
      </a>
    </div>
  </nav>

  <!-- Conteúdo Principal -->
  <main class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
        <div class="card bg-panel border-secondary-subtle rounded-4 shadow-lg">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <span class="badge rounded-pill text-bg-secondary bg-opacity-50 border border-secondary mb-2">
                Novo Jogador
              </span>
              <h1 class="h4 fw-bold text-white mb-1">Crie sua conta no GameVault</h1>
              <p class="small text-secondary-custom mb-0">Comece a organizar e avaliar sua coleção de jogos</p>
            </div>

            <form method="POST" action="'.$action.'">
              <div class="row g-3">
                <div class="col-12">
                  <label for="email" class="form-label small text-secondary-custom">E-mail *</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-envelope"></i>
                    </span>
                    <input
                      type="email"
                      id="email"
                      name="'.$emailUsuario.'"
                      class="form-control bg-input text-dark border-secondary-subtle"
                      placeholder="voce@exemplo.com"
                      required
                    />
                  </div>
                </div>

                <div class="col-12">
                  <label for="senha" class="form-label small text-secondary-custom">Senha *</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-lock"></i>
                    </span>
                    <input
                      type="password"
                      id="senha"
                      name="'.$senhaUsuario.'"
                      minlength="6"
                      class="form-control bg-input text-dark border-secondary-subtle"
                      placeholder="Mín. 6 caracteres"
                      required
                    />
                  </div>
                </div>

                <div class="col-12">
                  <label for="plataforma_fav" class="form-label small text-secondary-custom">Plataforma principal (opcional)</label>
                  <select id="plataforma_fav" name="plataforma_fav" class="form-select bg-input text-dark border-secondary-subtle">
                    <option value="">Selecione...</option>
                    <option value="PC">PC</option>
                    <option value="PlayStation">PlayStation</option>
                    <option value="Xbox">Xbox</option>
                    <option value="Nintendo Switch">Nintendo Switch</option>
                    <option value="Mobile">Mobile / Portátil</option>
                  </select>
                </div>

                <div class="col-12 mt-4">
                  <div class="d-grid">
                    <button type="submit" class="btn btn-accent fw-semibold py-2">
                      Criar usuário <i class="bi bi-check2-circle ms-1"></i>
                    </button>
                  </div>
                </div>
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

function criaFormularioEdicaoUsuario($idUsuario, $emailUsuario, $senhaUsuario) {
  return '<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Editar Usuário — GameVault</title>

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- CSS customizado -->
  <link rel="stylesheet" href="assets/css/catalogo.css" />
</head>
<body class="bg-dark text-light d-flex flex-column min-vh-100 hero-glow">

  <!-- Navbar minimalista -->
  <nav class="navbar navbar-dark bg-panel border-bottom border-secondary-subtle">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
        <span class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3">
          <i class="bi bi-controller"></i>
        </span>
        <span>GameVault</span>
      </a>
      <a href="login.php" class="btn btn-sm btn-outline-secondary text-light">
        Já tenho conta
      </a>
    </div>
  </nav>

  <!-- Conteúdo Principal -->
  <main class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
        <div class="card bg-panel border-secondary-subtle rounded-4 shadow-lg">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <span class="badge rounded-pill text-bg-secondary bg-opacity-50 border border-secondary mb-2">
                Editar Perfil
              </span>
              <h1 class="h4 fw-bold text-white mb-1">Atualize sua conta no GameVault</h1>
              <p class="small text-secondary-custom mb-0">Altere seus dados de acesso abaixo</p>
            </div>

            <form method="POST" action="editar-usuario.php">
              <div class="row g-3">
                <div class="col-12">
                  <label for="id_usuario" class="form-label small text-secondary-custom">ID do Usuário *</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-hash"></i>
                    </span>
                    <input type="hidden" name="ID" value="'.$idUsuario.'" />
                    <input
                      type="number"
                      id="id_usuario"
                      name="'.$idUsuario.'"
                      class="form-control bg-input text-dark border-secondary-subtle"
                      placeholder="ID"
                      required
                    />
                  </div>
                </div>

                <div class="col-12">
                  <label for="email" class="form-label small text-secondary-custom">E-mail *</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-envelope"></i>
                    </span>
                    <input
                      type="email"
                      id="email"
                      name="'.$emailUsuario.'"
                      class="form-control bg-input text-dark border-secondary-subtle"
                      placeholder="voce@exemplo.com"
                      value="'.$emailUsuario.'"
                      required
                    />
                  </div>
                </div>

                <div class="col-12">
                  <label for="senha" class="form-label small text-secondary-custom">Senha *</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-lock"></i>
                    </span>
                    <input
                      type="password"
                      id="senha"
                      name="senha"
                      minlength="6"
                      class="form-control bg-input text-dark border-secondary-subtle"
                      placeholder="Mín. 6 caracteres"
                      required
                    />
                  </div>
                </div>

                <div class="col-12">
                  <label for="plataforma_fav" class="form-label small text-secondary-custom">Plataforma principal (opcional)</label>
                  <select id="plataforma_fav" name="plataforma_fav" class="form-select bg-input text-dark border-secondary-subtle">
                    <option value="">Selecione...</option>
                    <option value="PC">PC</option>
                    <option value="PlayStation">PlayStation</option>
                    <option value="Xbox">Xbox</option>
                    <option value="Nintendo Switch">Nintendo Switch</option>
                    <option value="Mobile">Mobile / Portátil</option>
                  </select>
                </div>

                <div class="col-12 mt-4">
                  <div class="d-grid">
                    <button type="submit" class="btn btn-accent fw-semibold py-2">
                      Salvar alterações <i class="bi bi-check2-circle ms-1"></i>
                    </button>
                  </div>
                </div>
              </div>
            </form>

            <p class="text-center small text-secondary-custom mt-4 mb-0">
              Já possui cadastro?
              <a href="login.php" class="fw-semibold text-decoration-none" style="color: #818cf8;">Fazer login</a>
            </p>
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