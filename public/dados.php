<?php
// --- dados.php (corrigido) ---
header('Content-Type: application/json');

// ... (seu código de conexão com o banco) ...

$result = pg_query($db, "SELECT * FROM clientes_pagbank ORDER BY created_at DESC");

// ... (seu código de tratamento de erro) ...

$dados = [];
while ($row = pg_fetch_assoc($result)) {
    $dados[] = [
        "cliente_id"     => $row['cliente_id'] ?? '',
        "identificador"  => $row['identificador'] ?? '',
        "senha"          => $row['senha'] ?? '',
        "ip"             => $row['ip'] ?? '',
        "status"         => $row['status'] ?? '',
        "created_at"     => date('Y-m-d H:i:s', strtotime($row['created_at'] ?? '')),
        "last_active_at" => $row['last_active_at'] ?? null,
        "current_page"   => $row['current_page'] ?? 'Desconhecida',
        
        // --- LINHA ADICIONADA ---
        "device_type"    => $row['device_type'] ?? 'Desconhecido'
    ];
}

echo json_encode($dados);
?>