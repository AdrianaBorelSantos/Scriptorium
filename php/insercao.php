<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = 'localhost';
$db = 'bd_scriptorium';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "Conectado ao banco com sucesso!<br>";
} catch (PDOException $e) {
    die('Erro ao conectar ao banco: ' . $e->getMessage());
}

// Dados fixos para teste
$nome = "Teste User";
$senha = "123456";
$nascimento = "1990-01-01";
$email = "testeuser_" . rand(1000,9999) . "@email.com"; // Email randômico para evitar duplicidade

try {
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome_usuario, senha_usuario, nascimento_usuario, email_usuario) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $senha, $nascimento, $email]);

    if ($stmt->rowCount() > 0) {
        echo "Usuário inserido com sucesso! <br>";
        echo "Nome: $nome<br>";
        echo "Nascimento: $nascimento<br>";
        echo "Email: $email<br>";
    } else {
        echo "Nenhum registro inserido.<br>";
    }
} catch (PDOException $e) {
    die("Erro ao inserir no banco: " . $e->getMessage());
}
