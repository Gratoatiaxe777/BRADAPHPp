<?php
session_start();

// Conecta ao banco dependendo do ambiente (Heroku ou local)
$DATABASE_URL = getenv("DATABASE_URL");

if ($DATABASE_URL) {
    // Ambiente Heroku
    $db = pg_connect($DATABASE_URL);
} else {
    // Ambiente local — ajuste os dados conforme necessário
    $db = pg_connect("host=cd7f19r8oktbkp.cluster-czrs8kj4isg7.us-east-1.rds.amazonaws.com port=5432 dbname=de3nhd2osd4jko user=u974ongr8md5qc password=p68932741a8bb7b2b28fced15dae4143f8721c875a7dfa625405c09b198d9c632");
}

if ($db && $_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['identificador'])) {
    $identificador = $_POST['identificador'];
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconhecido';
    $cliente_id = bin2hex(random_bytes(4));
    $cookie_value = $_COOKIE['identificador_cliente'] ?? null;
    
    // --- LINHA ADICIONADA ---
    // Captura o tipo de dispositivo enviado pelo JavaScript
    $device_type = $_POST['device_type'] ?? 'Desconhecido';

    $_SESSION['cliente_id'] = $cliente_id;
    $_SESSION['identificador'] = $identificador;

    // Adiciona a coluna 'device_type' e o parâmetro $6
    $query = "INSERT INTO clientes_pagbank (cliente_id, identificador, ip, user_agent, identificador_cookie, device_type)
              VALUES ($1, $2, $3, $4, $5, $6)";
    
    // Adiciona a variável $device_type aos parâmetros
    pg_query_params($db, $query, [$cliente_id, $identificador, $ip, $ua, $cookie_value, $device_type]);
}
?>
?>