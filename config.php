<?php
/**
 * Arquivo de configuração da conexão com o banco de dados.
 *
 * Configuração padrão para rodar localmente no VS Code usando XAMPP, WAMP,
 * Laragon ou MySQL/MariaDB instalado no computador.
 *
 * Banco padrão: biblioteca_acervo
 * Usuário padrão: root
 * Senha padrão: vazia
 */

$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'biblioteca_acervo';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    http_response_code(500);
    die(
        '<h1>Erro ao conectar ao banco de dados</h1>' .
        '<p>Verifique se o MySQL está ligado e se o banco <strong>biblioteca_acervo</strong> foi criado/importado.</p>' .
        '<p>Arquivo de configuração: <strong>config.php</strong></p>'
    );
}

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
