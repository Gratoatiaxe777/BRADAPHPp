<?php
session_start();

$usuario = 'Notfakeluccas';
$senha   = '123456'; // Você pode trocar por uma hash no futuro

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $_POST['usuario'] ?? '';
  $pass = $_POST['senha'] ?? '';

if ($user === $usuario && $pass === $senha) {
    $_SESSION['admin_logado'] = true;
    $_SESSION['admin_usuario'] = $user; // <-- Adicione esta linha
    header('Location: admin.php');
    exit;
  } else {
    $erro = "Usuário ou senha incorretos!";
  }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <style>
    body {
      background: #0f111a; color: #fff; font-family: Arial, sans-serif;
      display: flex; justify-content: center; align-items: center; height: 100vh;
    }
    .box {
      background: #1c1e2f; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px #0006;
      width: 300px;
    }
    input {
      width: 100%; padding: 10px; margin: 10px 0; border: none; border-radius: 5px;
    }
    button {
      width: 100%; padding: 10px; background: #f8d501; border: none; border-radius: 5px; font-weight: bold;
      cursor: pointer;
    }
    .erro {
      color: red; text-align: center; margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Login Admin</h2>
    <?php if (!empty($erro)) echo "<div class='erro'>$erro</div>"; ?>
    <form method="POST">
      <input type="text" name="usuario" placeholder="Usuário" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button type="submit">Entrar</button>
    </form>
  </div>
</body>
</html>
