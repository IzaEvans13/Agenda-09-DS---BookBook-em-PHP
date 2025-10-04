<?php
ini_set('display_errors',1); error_reporting(E_ALL);
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'conexao.php';

if (empty($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$erro = null; $sucesso = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_livro = trim(mysqli_real_escape_string($conn, $_POST['nome_livro']));
    $autor = trim(mysqli_real_escape_string($conn, $_POST['autor']));
    $ano = intval($_POST['ano_publicacao'] ?? 0) ?: null;
    $idioma = trim(mysqli_real_escape_string($conn, $_POST['idioma']));
    $genero = trim(mysqli_real_escape_string($conn, $_POST['genero']));
    $isbn = trim(mysqli_real_escape_string($conn, $_POST['ISBN']));
    $id_usuario = $_SESSION['id_usuario'];

    // upload capa (opcional)
    $caminho_capa = null;
    if (!empty($_FILES['capa']['name'])) {
        $updir = __DIR__ . '/capas';
        if (!is_dir($updir)) mkdir($updir,0755,true);
        $file = $_FILES['capa'];
        if ($file['error'] === UPLOAD_ERR_OK) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
            if (!isset($allowed[$mime])) {
                $erro = "Tipo de arquivo inválido para capa.";
            } elseif ($file['size'] > 2*1024*1024) {
                $erro = "Capa muito grande (máx 2MB).";
            } else {
                $ext = $allowed[$mime];
                $new = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $updir . '/' . $new)) {
                    $caminho_capa = 'capas/' . $new;
                } else $erro = "Erro ao salvar capa.";
            }
        } else $erro = "Erro no upload.";
    }

    if (!$erro) {
        $stmt = $conn->prepare("INSERT INTO livro (ISBN, nome_livro, autor, ano_publicacao, idioma, genero, id_usuario) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssisii", $isbn, $nome_livro, $autor, $ano, $idioma, $genero, $id_usuario);
        // Note: ano_publicacao INT, id_usuario INT; if nulls needed adapt types
        if ($stmt->execute()) {
            // if you want to save the cover path in a column, add that column and update here
            $sucesso = "Livro cadastrado com sucesso.";
        } else {
            $erro = "Erro ao cadastrar: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><title>Cadastrar Livro - BookBook</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="header">
    <div class="brand">
      <div class="logo">BB</div>
      <div class="title"><h1>Cadastrar Livro</h1><p class="small">Adicione um exemplar à sua estante</p></div>
    </div>
    <div class="header-actions">
      <div class="small">Olá, <strong><?=htmlspecialchars($_SESSION['nome'])?></strong></div>
      <a class="btn" href="home.php">Voltar</a>
      <a class="btn ghost" href="logout.php">Sair</a>
    </div>
  </div>

  <div class="container">
    <div class="card" style="max-width:720px;margin:auto;">
      <?php if($sucesso): ?><p class="success"><?=htmlspecialchars($sucesso)?></p><?php endif; ?>
      <?php if($erro): ?><p class="error"><?=htmlspecialchars($erro)?></p><?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="form-row">
          <div>
            <label>Nome do livro</label>
            <input type="text" name="nome_livro" required>
          </div>
          <div>
            <label>Autor</label>
            <input type="text" name="autor" required>
          </div>
        </div>

        <div class="form-row">
          <div>
            <label>Ano de publicação</label>
            <input type="number" name="ano_publicacao" min="1000" max="<?=date('Y')?>">
          </div>
          <div>
            <label>Idioma</label>
            <input type="text" name="idioma">
          </div>
        </div>

        <div class="form-row">
          <div>
            <label>Gênero</label>
            <select name="genero" required>
              <option value="">Selecione</option>
              <option>Fantasia</option>
              <option>Romance</option>
              <option>Terror</option>
              <option>Suspense</option>
              <option>Ficção Científica</option>
              <option>Biografia</option>
              <option>Outros</option>
            </select>
          </div>
          <div>
            <label>ISBN</label>
            <input type="text" name="ISBN">
          </div>
        </div>

        <div class="form-row single">
          <label>Capa (opcional, JPG/PNG/WEBP, máx 2MB)</label>
          <input type="file" name="capa" accept="image/*">
        </div>

        <div class="form-actions">
          <button class="btn" type="submit">Salvar Livro</button>
          <a class="btn ghost" href="home.php">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
