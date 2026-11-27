<?php
// Conexiones a las bases de datos. Los datos vienen de compose.yaml (environment).

function conectarPostgres(): PDO {
    $host = getenv('PG_HOST') ?: 'db';
    $port = getenv('PG_PORT') ?: '5432';
    $db   = getenv('PG_DB')   ?: 'tienda';
    return new PDO("pgsql:host=$host;port=$port;dbname=$db",
        getenv('PG_USER') ?: 'admin', getenv('PG_PASS') ?: 'admin123',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
}

function conectarMysql(): PDO {
    $host = getenv('MY_HOST') ?: 'mysql';
    $db   = getenv('MY_DB')   ?: 'tienda';
    return new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",
        getenv('MY_USER') ?: 'admin', getenv('MY_PASS') ?: 'admin123',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_TIMEOUT => 3]);
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
