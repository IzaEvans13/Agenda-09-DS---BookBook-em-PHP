<?php
ini_set('display_errors',1); error_reporting(E_ALL);
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'conexao.php';

$erro = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim(mysqli_real_escape_string($conn, $_POST['nome']));
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $senha = $_POST['senha'];
    $senha_conf = $_POST['senha_conf'];

    if ($senha !== $senha_conf) {
        $erro = "As senhas não conferem.";
    } else {
        // checar duplicados
        $stmt = $conn->prepare("SELECT id_usuario FROM usuario WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss",$username,$email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $erro = "E-mail ou username já cadastrado.";
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuario (nome, username, email, senha) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss", $nome, $username, $email, $hash);
            if ($stmt->execute()) {
                header("Location: login.php?sucesso=1");
                exit;
            } else {
                $erro = "Erro ao cadastrar: " . $stmt->error;
            }
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><title>Cadastrar - BookBook</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="header">
    <div class="brand">
      <div class="logo">BB</div>
      <div class="title"><h1>Criar Conta</h1><p class="small">Junte-se à sua estante</p></div>
    </div>
    <div class="header-actions">
      <a class="btn secondary" href="index.php">Voltar</a>
      <a class="btn ghost" href="login.php">Entrar</a>
    </div>
  </div>

  <div class="container">
    <div class="card" style="max-width:640px;margin:auto;">
      <h2>Cadastro</h2>
      <?php if($erro): ?><p class="error"><?=htmlspecialchars($erro)?></p><?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="form-row">
          <div>
            <label>Nome completo</label>
            <input type="text" name="nome" required>
          </div>
          <div>
            <label>Username</label>
            <input type="text" name="username" required>
          </div>
        </div>

        <div class="form-row">
          <div>
            <label>E-mail</label>
            <input type="email" name="email" required>
          </div>
          <div>
            <label>Senha</label>
            <input type="password" name="senha" required>
          </div>
        </div>

        <div class="form-row single">
          <label>Confirmar senha</label>
          <input type="password" name="senha_conf" required>
        </div>

        <input type="file" name="foto" accept="image/*"><br>

        <div class="form-actions">
          <button class="btn" type="submit">Criar Conta</button>
          <a class="btn ghost" href="index.php">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
