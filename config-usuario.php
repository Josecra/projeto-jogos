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
$sql = "UPDATE `usuario` SET `ID` = '$ID', `email` = '$email', `senha` = '$senha' WHERE `usuario`.`ID` = 6";

if(mysqli_query($conn, $sql)){
    echo "Usuario cadastrado com sucesso";
} else {
    echo "Erro ao cadastrar usuário: " . mysqli_error($conn);
}
}

function listarUsuarios($conn){
$sql = 'SELECT * FROM `usuario`';
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    echo '<main class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
        <div class="card bg-panel border-secondary-subtle rounded-4 shadow-lg">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <span class="badge rounded-pill text-bg-secondary bg-opacity-50 border border-secondary mb-2">
                Lista de Usuários
              </span>
              <h1 class="h4 fw-bold text-white mb-1">Usuários cadastrados</h1>
            </div>
            <table class="table table-dark table-striped table-hover">
              <thead>
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col">E-mail</th>
                  <th scope="col">Senha</th>
                </tr>
              </thead>
              <tbody>';

              while($dados = mysqli_fetch_assoc($result)){
                echo '<tr>
                  <th scope="row">'.$dados['ID'].'</th>
                  <td>'.$dados['email'].'</td>
                  <td>'.md5($dados['senha']).'</td>
                </tr>';
              }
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
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.html">
        <span class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3">
          <i class="bi bi-controller"></i>
        </span>
        <span>GameVault</span>
      </a>
      <a href="login.html" class="btn btn-sm btn-outline-secondary text-light">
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
                Novo Jogador
              </span>
              <h1 class="h4 fw-bold text-white mb-1">Crie sua conta no GameVault</h1>
              <p class="small text-secondary-custom mb-0">Comece a organizar e avaliar sua coleção de jogos</p>
            </div>

            <form method="POST" action="'.$action.'">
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
                      class="form-control bg-input text-light border-secondary-subtle"
                      placeholder="voce@exemplo.com"
                      required
                    />
                  </div>
                </div>

                <div class="col-md-6">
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
                      class="form-control bg-input text-light border-secondary-subtle"
                      placeholder="Mín. 6 caracteres"
                      required
                    />
                  </div>
                </div>

                <div class="col-12">
                  <label for="plataforma_fav" class="form-label small text-secondary-custom">Plataforma principal (opcional)</label>
                  <select id="plataforma_fav" name="plataforma_fav" class="form-select bg-input text-light border-secondary-subtle">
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
                      Criar minha conta <i class="bi bi-check2-circle ms-1"></i>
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
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.html">
        <span class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3">
          <i class="bi bi-controller"></i>
        </span>
        <span>GameVault</span>
      </a>
      <a href="login.html" class="btn btn-sm btn-outline-secondary text-light">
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
                Novo Jogador
              </span>
              <h1 class="h4 fw-bold text-white mb-1">Crie sua conta no GameVault</h1>
              <p class="small text-secondary-custom mb-0">Comece a organizar e avaliar sua coleção de jogos</p>
            </div>

            <form method="POST" action="editar-usuario.php">
            <div class="col-12">
                  <label for="email" class="form-label small text-secondary-custom">E-mail *</label>
                  <div class="input-group">
                    <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                      <i class="bi bi-envelope"></i>
                    </span>
                    <input
                      type="email"
                      id="email"
                      name="'.$idUsuario.'"
                      class="form-control bg-input text-light border-secondary-subtle"
                      placeholder="voce@exemplo.com"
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
                      class="form-control bg-input text-light border-secondary-subtle"
                      placeholder="voce@exemplo.com"
                      required
                    />
                  </div>
                </div>

                <div class="col-md-6">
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
                      class="form-control bg-input text-light border-secondary-subtle"
                      placeholder="Mín. 6 caracteres"
                      required
                    />
                  </div>
                </div>

                <div class="col-12">
                  <label for="plataforma_fav" class="form-label small text-secondary-custom">Plataforma principal (opcional)</label>
                  <select id="plataforma_fav" name="plataforma_fav" class="form-select bg-input text-light border-secondary-subtle">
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
                      Criar minha conta <i class="bi bi-check2-circle ms-1"></i>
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