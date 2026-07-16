<?php
/**
 * Conexão com o Banco de Dados via PDO
 */

$host = 'localhost';
$db   = 'intranet';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     $pdo->exec("SET NAMES utf8mb4");
} catch (\PDOException $e) {
     die("Falha na conexão com o banco de dados: " . $e->getMessage());
}

/**
 * Retorna o conteúdo de um campo/página editável a partir da sua chave.
 */
function getPageContent($chave, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT CONTEUDO FROM `TB_PAGINAS` WHERE `CHAVE` = ?");
        $stmt->execute([$chave]);
        $content = $stmt->fetchColumn();
        return $content !== false ? $content : $default;
    } catch (PDOException $e) {
        return $default;
    }
}
