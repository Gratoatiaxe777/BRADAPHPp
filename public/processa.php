<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$DATABASE_URL = getenv("DATABASE_URL");

if (!$DATABASE_URL) {
  die("Erro: DATABASE_URL não definido. Confirme se está rodando no Heroku.");
}

$db = pg_connect($DATABASE_URL);

if (!$db) {
  die("Erro ao conectar ao banco de dados PostgreSQL.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $cliente_id = $_SESSION['cliente_id'] ?? null;
  $senha      = implode('', $_POST['senha'] ?? []);

  if ($cliente_id && $senha) {
    $query = "UPDATE clientes_pagbank SET senha = $1 WHERE cliente_id = $2";
    pg_query_params($db, $query, [$senha, $cliente_id]);
  }

  header("Location: aguarde.php");
  exit();
}
