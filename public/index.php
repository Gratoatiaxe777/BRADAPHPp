<?php
session_start();
if (!isset($_COOKIE['identificador_cliente'])) {
    setcookie('identificador_cliente', $proto, time()+86400*30, '/');
    // sincroniza já neste request
    $_COOKIE['identificador_cliente'] = $proto;
}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Redirecionando...</title>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const userAgent = navigator.userAgent.toLowerCase();

      const isMobile = /iphone|ipod|android|webos|blackberry|iemobile|opera mini/.test(userAgent);

      // Redireciona para login adequado
      if (window.location.pathname.includes("senha")) {
        window.location.href = isMobile ? "senha.php" : "senha-desktop.php";
      } else {
        window.location.href = isMobile ? "login.php" : "login-desktop.php";
      }
    });
  </script>
</head>
<body>
  <p>Redirecionando para sua versão...</p>
</body>
</html>
