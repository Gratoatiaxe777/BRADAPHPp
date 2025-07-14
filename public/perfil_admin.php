<?php
session_start();
if (!isset($_SESSION['admin_logado'])) {
    header('Location: login-admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Admin - Painel PagBank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #1e1e2d; --sidebar-bg: #151521; --card-bg: #27293d;
            --text-light: #f0f0f0; --text-muted: #a1a5b7; --border-color: #323448;
            --primary-color: #009ef7; --danger-color: #f1416c; --success-color: #50cd89;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--bg-dark); color: var(--text-light); display: flex; height: 100vh; overflow: hidden; }
        .sidebar-left { width: 260px; background-color: var(--sidebar-bg); padding: 1.5rem; display: flex; flex-direction: column; border-right: 1px solid var(--border-color); }
        .main-content-area { flex-grow: 1; padding: 1.5rem; overflow-y: auto; }
        .header h1 { margin: 0 0 1.5rem 0; font-size: 1.8rem; }
        .card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; padding: 2rem; }
        .card h2 { margin-top: 0; margin-bottom: 1rem; }
        .card p { color: var(--text-muted); }
        .btn-voltar { display: inline-block; margin-top: 1.5rem; padding: 10px 20px; background-color: var(--primary-color); color: white; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <aside class="sidebar-left">
        <a href="admin.php" class="btn-voltar" style="text-align:center;">Voltar ao Painel</a>
    </aside>

    <main class="main-content-area">
        <div class="header">
            <h1>Perfil do Administrador</h1>
        </div>
        <div class="card">
            <h2>Informações do Perfil</h2>
            <p><strong>Nome de Usuário:</strong> <?php echo htmlspecialchars($_SESSION['admin_usuario'] ?? 'N/A'); ?></p>
            <p><strong>Nível de Acesso:</strong> Total</p>
            <p>Esta é a área de perfil. No futuro, você pode adicionar mais detalhes e a opção de editar as informações aqui.</p>
        </div>
    </main>
</body>
</html>