<?php

require __DIR__ . '/vendor/autoload.php';

use App\Config\Database;

echo "Iniciando configuração do banco de dados...\n";

// 1. Instancia a conexão
$database = new Database();
$pdo = $database->connect();

// 2. Lê o arquivo SQL
$sql = file_get_contents(__DIR__ . '/src/Config/schema.sql');

try {
    // 3. Executa o SQL
    $pdo->exec($sql);
    echo "Sucesso! Tabelas 'users' e 'poems' criadas (se não existiam).\n";
} catch (PDOException $e) {
    echo "Erro ao criar tabelas: " . $e->getMessage() . "\n";
}