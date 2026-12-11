
<?php

$isLocal = false;

$serverName = $_SERVER['SERVER_NAME'] ?? '';
$serverAddr = $_SERVER['SERVER_ADDR'] ?? '';
$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';

if (PHP_SAPI === 'cli') {
    $isLocal = true;
} elseif (
    in_array($serverName, ['localhost', '127.0.0.1', '::1'], true) ||
    in_array($serverAddr, ['127.0.0.1', '::1'], true) ||
    in_array($remoteAddr, ['127.0.0.1', '::1'], true)
) {
    $isLocal = true;
}

// Configuração local
$localConfig = [
    'host' => 'localhost',
    'user' => 'root',
    'pass' => '',
    'dbname' => 'taskflow'
];

// Configuração InfinityFree
$prodConfig = [
    'host' => "sql205.infinityfree.com",
    'user' => "if0_43674305",
    'pass' => "38plsWidyzaT",
    'dbname' => "if0_43674305_taskFlow"
];

// Seleciona o ambiente
$config = $isLocal ? $localConfig : $prodConfig;

$host = $config['host'];
$dbname = $config['dbname'];
$user = $config['user'];
$pass = $config['pass'];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
