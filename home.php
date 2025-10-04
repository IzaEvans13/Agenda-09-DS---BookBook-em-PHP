<?php
ini_set('display_errors',1); error_reporting(E_ALL);
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'conexao.php';

if (empty($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
// buscar livros do usuário
$stmt = $conn->prepare("SELECT id_livro, ISBN, nome_livro, autor, ano_publicacao, idioma, genero FROM livro WHERE id_usuario = ? ORDER BY id_livro DESC");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$res = $stmt->get_result();
$livros = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><title>Home - BookBook</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="header">
    <div class="brand">
      <div class="logo">BB</div>
      <div class="title"><h1>Sua Estante</h1><p class="small">Meus livros</p></div>
    </div>
    <div class="header-actions">
      <div class="small">Olá, <strong><?=htmlspecialchars($_SESSION['nome'])?></strong></div>
      <a class="btn" href="cadastro_livro.php">➕ Novo Livro</a>
      <a class="btn ghost" href="logout.php">🔒 Sair</a>
    </div>
  </div>

  <div class="container">
    <div class="card">
      <h2>Meus Livros</h2>
      <?php if(empty($livros)): ?>
        <p class="small">Nenhum livro cadastrado ainda. <a href="cadastro_livro.php" class="btn" style="display:inline-block;margin-left:8px;">Adicionar</a></p>
      <?php else: ?>
        <div class="books-grid">
          <?php foreach($livros as $l): ?>
            <div class="book">
              <div class="cover">
                <!-- se tiver capa, exiba a imagem. Caso não, abre inicial do título -->
                <?= htmlspecialchars(substr($l['nome_livro'],0,2)) ?>
              </div>
              <div class="meta">
                <h3><?=htmlspecialchars($l['nome_livro'])?></h3>
                <p class="small"><?=htmlspecialchars($l['autor'])?></p>
                <p class="small">Gênero: <?=htmlspecialchars($l['genero'])?></p>
                <p class="small">Ano: <?=htmlspecialchars($l['ano_publicacao'])?> • Idioma: <?=htmlspecialchars($l['idioma'])?></p>
                <p class="small">ISBN: <?=htmlspecialchars($l['ISBN'])?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
