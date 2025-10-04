<?php
ini_set('display_errors',1); error_reporting(E_ALL);
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'conexao.php';

$erro = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $senha = $_POST['senha'];

    $stmt = $conn->prepare("SELECT id_usuario, nome, senha FROM usuario WHERE username = ? LIMIT 1");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $u = $res->fetch_assoc();
        if (password_verify($senha, $u['senha'])) {
            $_SESSION['id_usuario'] = $u['id_usuario'];
            $_SESSION['nome'] = $u['nome'];
            header("Location: home.php");
            exit;
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Usuário não encontrado.";
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><title>Login - BookBook</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="header">
    <div class="brand">
      <div class="logo">BB</div>
      <div class="title"><h1>Entrar</h1><p class="small">Acesse sua estante</p></div>
    </div>
    <div class="header-actions">
      <a class="btn secondary" href="index.php">Voltar</a>
      <a class="btn ghost" href="cadastro.php">Criar Conta</a>
    </div>
  </div>

  <div class="container">
    <div class="card" style="max-width:520px;margin:auto;">
      <h2>Login</h2>
      <?php if($erro): ?><p class="error"><?=htmlspecialchars($erro)?></p><?php endif; ?>
      <?php if(isset($_GET['sucesso'])): ?><p class="success">Cadastro realizado. Faça login.</p><?php endif; ?>

      <form method="post">
        <div class="form-row single">
          <label>Username</label>
          <input type="text" name="username" required>
        </div>
        <div class="form-row single">
          <label>Senha</label>
          <input type="password" name="senha" required>
        </div>
        <div class="form-actions">
          <button class="btn" type="submit">Entrar</button>
          <a class="btn ghost" href="index.php">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
