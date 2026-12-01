<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (file_exists(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

function mysql_pdo_conn() {
    $BD_HOST = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: 'localhost');
    $BD_USER = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'root');
    $BD_PASS = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') ?: '');
    $BD_NAME = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'database_foodsave');

    try {
        return new PDO(
            "mysql:host={$BD_HOST};dbname={$BD_NAME};charset=utf8mb4",
            $BD_USER,
            $BD_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
    catch (PDOException $e) {
        error_log("Erro com o banco de dados: " . $e->getMessage());
        http_response_code(500);
        exit("Erro ao conectar com o banco de dados. Verifique os dados em config.local.php.");
    }
    catch (Exception $e) {
        error_log("Erro: " . $e->getMessage());
        http_response_code(500);
        exit("Erro interno. Tente novamente mais tarde.");
    }
}
