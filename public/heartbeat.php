<?php
// Tenta obter a URL do banco de dados do ambiente (Heroku)
$DATABASE_URL = getenv("DATABASE_URL");

if (!$DATABASE_URL) {
    // Se não estiver no Heroku, use as credenciais locais
    // Substitua pelas suas credenciais locais se necessário
    $DATABASE_URL = "host=cd7f19r8oktbkp.cluster-czrs8kj4isg7.us-east-1.rds.amazonaws.com port=5432 dbname=de3nhd2osd4jko user=u974ongr8md5qc password=p68932741a8bb7b2b28fced15dae4143f8721c875a7dfa625405c09b198d9c632";
}

// Conecta ao banco de dados usando a URL
$db = pg_connect($DATABASE_URL);

if (!$db) {
    // Se a conexão falhar, envia uma resposta de erro 503
    http_response_code(503);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Serviço indisponível: não foi possível conectar ao banco de dados.']);
    exit; // Interrompe a execução
}

// Verifica se o identificador do cookie foi enviado via POST
if (isset($_POST['identificador_cookie'])) {
    
    $cookie = $_POST['identificador_cookie'];
    
    // Pega a data e hora atual em formato UTC
    $now = gmdate("Y-m-d H:i:s");

    // --- CORREÇÃO PRINCIPAL: USANDO pg_query_params ---
    
    // 1. A query SQL com os placeholders corretos para pg_query_params ($1, $2, ...)
    $query = "UPDATE clientes_pagbank SET last_active_at = $1 WHERE identificador_cookie = $2";
    
    // 2. Um array com os parâmetros que serão inseridos na query
    $params = [$now, $cookie];

    // 3. Executa a query usando a função correta e a conexão $db
    $result = pg_query_params($db, $query, $params);
    
    // Verifica se a execução foi bem-sucedida
    if ($result) {
        // Responde com sucesso
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success']);
    } else {
        // Se a query falhar
        header('Content-Type: application/json');
        http_response_code(500);
        // Opcional: logar o erro para depuração futura pg_last_error($db)
        echo json_encode(['status' => 'error', 'message' => 'Falha ao atualizar o status do cliente.']);
    }
    
} else {
    // Se o POST não contiver o cookie, retorna erro 400
    header('Content-Type: application/json');
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Cookie identifier not provided.']);
}
?>