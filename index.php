<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>BookBook - Início</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="header">
    <div class="brand">
      <div class="logo">BB</div>
      <div class="title">
        <h1>📚 BookBook</h1>
        <p>Sua estante digital — organize, registre e compartilhe leituras</p>
      </div>
    </div>

    <div class="header-actions">
      <?php if(!empty($_SESSION['nome'])): ?>
        <div class="small">Olá, <strong><?=htmlspecialchars($_SESSION['nome'])?></strong></div>
        <a class="btn" href="home.php">Abrir Estante</a>
        <a class="btn ghost" href="logout.php">Sair</a>
      <?php else: ?>
        <a class="btn" href="login.php">Entrar</a>
        <a class="btn secondary" href="cadastro.php">Cadastrar</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="container">
    <div class="card">
      <h2>Bem-vinda(o)!</h2>
      <p class="small">Organize seus livros, registre leituras e mantenha uma estante digital com capas, autores e informações essenciais.</p>
      <div style="margin-top:16px">
        <a class="btn" href="login.php">Entrar</a>
        <a class="btn secondary" href="cadastro.php">Criar Conta</a>
      </div>
    </div>

    <div class="card">
      <h3>Como funciona</h3>
      <ol class="small" style="margin-top:8px; padding-left:18px;">
        <li>Crie uma conta.</li>
        <li>Cadastre seus livros (ISBN, título, autor, ano, idioma, gênero).</li>
        <li>Visualize sua estante e edite conforme precisar.</li>
      </ol>
    </div>
  </div>
</body>
</html>
