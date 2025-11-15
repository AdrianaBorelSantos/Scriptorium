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
    header('Location: cadastro_livro.html');
    exit;
}

// Coleta e sanitiza os dados
$titulo = trim($_POST['titulo'] ?? '');
$autor = trim($_POST['autor'] ?? '');
$ano = trim($_POST['ano'] ?? '');
$genero = trim($_POST['genero'] ?? '');

// Validações básicas
if (!$titulo || !$autor || !$ano) {
    die('Por favor, preencha todos os campos obrigatórios (título, autor e ano).');
}

// Valida ano (entre 1000 e o ano atual)
$anoAtual = date('Y');
if (!preg_match('/^\d{4}$/', $ano) || $ano < 1000 || $ano > $anoAtual) {
    die('Ano de publicação inválido.');
}

// Insere no banco
try {
    $stmt = $pdo->prepare("
        INSERT INTO livros (titulo, autor, ano_publicacao, genero)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$titulo, $autor, $ano, $genero]);

    // Redireciona ou confirma sucesso
    echo "Livro cadastrado com sucesso!";
    // header('Location: lista_livros.php'); // Se quiser redirecionar
    exit;
} catch (PDOException $e) {
    die("Erro ao cadastrar o livro: " . $e->getMessage());
}
