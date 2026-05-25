<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function mysql_pdo_conn() {
    $BD_HOST = 'localhost';
    $BD_USER = 'root';
    $BD_PASS = '';
    $BD_NAME = 'database_foodSave';

    try {
        return new PDO("mysql:dbname=" . $BD_NAME . ";charset=utf8;host=" . $BD_HOST, $BD_USER, $BD_PASS);
    }
    catch (PDOException $e) {
        exit("Erro com o banco de dados: " . $e->getMessage());
    }
    catch (Exception $e) {
        exit("Erro: " . $e->getMessage());
    }
}
