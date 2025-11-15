<?php
session_start();

// Configurações do banco
$host = 'localhost';
$db = 'bd_scriptorium';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Erro ao conectar ao banco: ' . $e->getMessage());
}

// Garante que veio via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.html');
    exit;
}

// Coleta e valida os dados
$nome = trim($_POST['nome'] ?? '');
$nascimento = $_POST['nascimento'] ?? '';
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if (!$nome || !$nascimento || !$email || !$senha) {
    die('Por favor, preencha todos os campos.');
}

// Valida data de nascimento
$date = DateTime::createFromFormat('Y-m-d', $nascimento);
if (!$date || $date->format('Y-m-d') !== $nascimento) {
    die('Data de nascimento inválida. Use o formato YYYY-MM-DD.');
}

// Valida senha com exatamente 5 dígitos numéricos
if (!preg_match('/^\d{5}$/', $senha)) {
    die('A senha deve conter exatamente 5 dígitos numéricos.');
}

$nascimento_formatado = $date->format('Y-m-d');

// Verifica se email já existe
$stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email_usuario = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    die('Este e-mail já está cadastrado.');
}

// Insere no banco
try {
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome_usuario, senha_usuario, nascimento_usuario, email_usuario) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $senha, $nascimento_formatado, $email]);

    // Redireciona para a página de login após sucesso
    header('Location: login.html');
    exit;
} catch (PDOException $e) {
    die("Erro ao cadastrar: " . $e->getMessage());
}
