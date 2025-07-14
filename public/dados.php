<?php
header('Content-Type: application/json; charset=utf-8');

$DATABASE_URL = getenv("DATABASE_URL");
if (!$DATABASE_URL) {
    // Adapte para seu ambiente de teste local se necessário
    $DATABASE_URL = "host=SEU_HOST port=5432 dbname=SEU_DB user=SEU_USER password=SEU_PASS";
}

$db = pg_connect($DATABASE_URL);

if (!$db) {
    echo json_encode(["erro" => "Erro ao conectar ao banco de dados."]);
    exit;
}

$result = pg_query($db, "SELECT * FROM clientes_pagbank ORDER BY created_at DESC");

if (!$result) {
    echo json_encode(["erro" => "Erro na consulta SQL."]);
    exit;
}

$dados = [];
while ($row = pg_fetch_assoc($result)) {
    
    // --- Início da nova lógica de status ---
    
    $status_manual = $row['status'];
    $pagina_atual = $row['current_page'];
    $status_dinamico = 'Aguardando informações...'; // Mensagem padrão

    // Se o status não for uma ação manual do admin, define a mensagem pela página
    if ($status_manual !== 'aprovado' && $status_manual !== 'negado') {
        switch ($pagina_atual) {
            case 'login-desktop.php':
            case 'login.php':
                $status_dinamico = 'Usuário na tela de login, aguarde pela senha.';
                break;

            case 'senha-desktop.php':
            case 'senha.php':
                $status_dinamico = 'Usuário na tela de senha, aguardando digitação.';
                break;
            
            case 'aguarde.php':
                $status_dinamico = 'Aguardando liberação para a tela do QR Code.';
                break;

            case 'validacao.php':
            case 'validacao-mobile.php':
                $status_dinamico = 'Na tela do QR Code, faça o envio do QR real.';
                break;

            default:
                // Mantém a mensagem padrão se a página for nula ou desconhecida
                $status_dinamico = 'Aguardando ação do usuário...';
                break;
        }
    } else {
        // Se for um status manual, ele tem prioridade
        $status_dinamico = ucfirst($status_manual);
    }
    
    // --- Fim da nova lógica de status ---

    $dados[] = [
        "cliente_id"     => $row['cliente_id'] ?? '',
        "identificador"  => $row['identificador'] ?? '',
        "senha"          => $row['senha'] ?? '',
        "ip"             => $row['ip'] ?? '',
        "status"         => $status_dinamico, // Usamos o novo status dinâmico aqui
        "created_at"     => date('Y-m-d H:i:s', strtotime($row['created_at'] ?? '')),
        "last_active_at" => $row['last_active_at'] ?? null,
        "current_page"   => $row['current_page'] ?? 'Desconhecida',
        "device_type"    => $row['device_type'] ?? 'Desconhecido'
    ];
}

echo json_encode($dados);
?>