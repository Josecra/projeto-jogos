<?php

function verificaMensagem() {  
$tipo = "";
$mensagem = "";

    if(isset($_GET["mensagem"]))
    {
        $mensagem = $_GET["mensagem"];
    }

    if(isset($_GET["tipo"]))
    {
        $tipo = $_GET["tipo"];
    }

    if($mensagem != "")
    echo criaMensagem($tipo, $mensagem);
}

function criarTopo($logado = 0){
    return '<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GameVault — Destaques dos Jogos do Momento</title>

  <!-- Bootstrap 5.3 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <!-- Bootstrap Icons -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
  />
  <!-- CSS customizado -->
  <link rel="stylesheet" href="assets/css/catalogo.css" />
</head>
<body class="bg-dark text-light">
'.criaMenu($logado).'
  <!-- Bootstrap 5.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>';
}

function criaFormularioLogin($action){
 return '<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Entrar — GameVault</title>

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
      <a href="index.php" class="btn btn-sm btn-outline-secondary text-light">
        <i class="bi bi-arrow-left me-1"></i> Voltar a página inicial
      </a>
    </div>
  </nav>

  <!-- Conteúdo Principal -->
  <main class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
        <div class="card bg-panel border-secondary-subtle rounded-4 shadow-lg">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <div class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3 mb-3" style="width: 48px; height: 48px;">
                <i class="bi bi-controller fs-4"></i>
              </div>
              <h1 class="h4 fw-bold text-white mb-1">Bem-vindo de volta</h1>
              <p class="small text-secondary-custom mb-0">Acesse seu acervo pessoal de jogos</p>
            </div>

            <form method="POST" action="'.$action.'">
              <div class="mb-3">
                <label for="email" class="form-label small text-secondary-custom">E-mail</label>
                <div class="input-group">
                  <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                    <i class="bi bi-envelope"></i>
                  </span>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control bg-input text-light border-secondary-subtle"
                    placeholder="voce@exemplo.com"
                    required
                  />
                </div>
              </div>

              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center">
                  <label for="senha" class="form-label small text-secondary-custom">Senha</label>
                  <a href="#" class="small text-decoration-none" style="color: #818cf8;">Esqueceu a senha?</a>
                </div>
                <div class="input-group">
                  <span class="input-group-text bg-input border-secondary-subtle text-secondary-custom">
                    <i class="bi bi-lock"></i>
                  </span>
                  <input
                    type="password"
                    id="senha"
                    name="senha"
                    class="form-control bg-input text-light border-secondary-subtle"
                    placeholder="••••••••"
                    required
                  />
                </div>
              </div>

              <div class="form-check mb-4">
                <input class="form-check-input bg-input border-secondary-subtle" type="checkbox" id="lembrar" name="lembrar" />
                <label class="form-check-label small text-secondary-custom" for="lembrar">
                  Manter conectado
                </label>
              </div>

              <div class="d-grid mb-3">
                <button type="submit" class="btn btn-accent fw-semibold py-2">
                  Entrar <i class="bi bi-box-arrow-in-right ms-1"></i>
                </button>
              </div>
            </form>

            <p class="text-center small text-secondary-custom mb-0">
              Ainda não tem uma conta?
              <a href="cadastrar-usuario.php" class="fw-semibold text-decoration-none" style="color: #818cf8;">Cadastre-se</a>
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

function criaMenu($logado = 1){
  $html = "";
  if($logado == 1){
    $html = '<nav class="navbar navbar-expand-lg navbar-dark bg-panel border-bottom border-secondary-subtle">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
        <span class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3">
          <i class="bi bi-controller"></i>
        </span>
        <span>GameVault</span>
      </a>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#menuPrincipal"
        aria-controls="menuPrincipal"
        aria-expanded="false"
        aria-label="Alternar navegação"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuPrincipal">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
          '.criaLinkMenu("perfil.php", "Inicio").'
          '.criaLinkMenu("cadastrar-postagem.php", "Cadastrar Postagem").'
          '.criaLinkMenu("listar-usuarios.php", "Listar Usuários").'
          '.criaLinkMenu("listar-postagens.php", "Listar Postagens").'
          '.criaLinkMenu("cadastrar-usuario.php", "Cadastrar Usuário").'
          '.criaLinkMenu("sair.php", "Sair").'
        </ul>
        </div>
      </div>
    </div>
  </nav>';
  } else {

    $html = '<nav class="navbar navbar-expand-lg navbar-dark bg-panel border-bottom border-secondary-subtle">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
        <span class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3">
          <i class="bi bi-controller"></i>
        </span>
        <span>GameVault</span>
      </a>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#menuPrincipal"
        aria-controls="menuPrincipal"
        aria-expanded="false"
        aria-label="Alternar navegação"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuPrincipal">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
          '.criaLinkMenu("index.php", "Início").'
        </ul>
        </div>

        <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
          '.criaLinkLogin('login.php', 'Entrar').'
        </div>
      </div>
    </div>
  </nav>';
  }

  return $html;
}

function criaLinkMenu($link, $texto){
  $html = '<li class="nav-item">
            <a class="nav-link '.linkAtivo($link).'" href="'.$link.'">'.$texto.'</a>
          </li>';
   return $html;       
}

function criaLinkLogin($link, $texto){
  $html = '<a href="'.$link.'" class="btn btn-outline-light btn-sm fw-semibold px-3 py-2">
            <i class="bi bi-box-arrow-in-right me-1"></i> '.$texto.'
          </a>';
  return $html;
}

function linkAtivo($link){
  $resposta = "";
  $paginaAtual = basename($_SERVER['PHP_SELF']);
  if($paginaAtual == $link){
    $resposta = "active";
  }
  return $resposta;
}

function paginaRestrita($logado, $pagina, $mensagem = "Acesso restrito. Faça login para continuar"){
  if($logado == 0){
    header("Location: $pagina?mensagem=$mensagem&tipo=0");
  }
}

function criaMensagem($tipo, $mensagem) {
    $html = "";
    if ($mensagem != "") {
        if($tipo == 0) {
            $html = '<div class="mensagem erro">
        <ion-icon name="alert-circle-outline"></ion-icon>
        <span>'.$mensagem.'</span>
        <button class="fechar">
            <ion-icon name="close-outline"></ion-icon>
        </button>
    </div>';
        } else if($tipo == 1) {
            $html = '<div class="mensagem sucesso">
        <ion-icon name="checkmark-circle-outline"></ion-icon>
        <span>'.$mensagem.'</span>
        <button class="fechar">
            <ion-icon name="close-outline"></ion-icon>
        </button>
    </div>';
        }        
    }
    return $html;
}

function criarTopoHero($logado = 0){
  return '<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GameVault — Destaques dos Jogos do Momento</title>

  <!-- Bootstrap 5.3 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <!-- Bootstrap Icons -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
  />
  <!-- CSS customizado -->
  <link rel="stylesheet" href="assets/css/catalogo.css" />
</head>
<body class="bg-dark text-light">

'.criaMenu($logado).'

  <!-- Hero: Jogo do Momento em Destaque -->
  <header class="py-4 py-md-5 border-bottom border-secondary-subtle hero-glow">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <span class="badge rounded-pill text-bg-secondary bg-opacity-50 border border-secondary mb-2">
            <i class="bi bi-fire text-warning me-1"></i> Destaque da Semana • Jogos do Momento
          </span>
          <h1 class="display-6 fw-bold mb-2">Os Jogos Mais Comentados do Momento</h1>
          <p class="text-secondary-custom mb-4">
            Acompanhe os títulos em alta na comunidade, notas de destaque e lançamentos que estão dominando as sessões.
          </p>
          <div class="d-flex flex-wrap gap-2">
            <a href="#em-alta" class="btn btn-accent fw-semibold">
              <i class="bi bi-stars me-1"></i> Ver destaques
            </a>
          </div>
        </div>
  </header>
  </main>


  <!-- Bootstrap 5.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>';
}
?>