<?php
session_start();
if (!isset($_SESSION['id_usuario'])) exit('Sessão expirada');
if (!isset($_POST['id_livro'])) exit('Livro não informado');

$id_usuario = $_SESSION['id_usuario'];
$nome_usuario = $_SESSION['nome_usuario'];
$id_livro = intval($_POST['id_livro']);

$host = '127.0.0.1';
$username = 'root';
$password = '';
$dbname = 'bd_scriptorium';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) die("Erro de conexão");

$stmt = $conn->prepare("SELECT titulo_livro FROM livros WHERE id_livro = ? AND status = 0");
$stmt->bind_param("i", $id_livro);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    exit("Livro indisponível ou já emprestado.");
}

$titulo_livro = $result->fetch_assoc()['titulo_livro'];
$data_emprestimo = date('Y-m-d');
$data_devolucao = date('Y-m-d', strtotime('+30 days'));

$stmt = $conn->prepare("INSERT INTO emprestimos (id_usuario, nome_usuario, id_livro, titulo_livro, data_emprestimo, data_devolucao) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isisss", $id_usuario, $nome_usuario, $id_livro, $titulo_livro, $data_emprestimo, $data_devolucao);

try {
    $stmt->execute();

    // Atualiza o status do livro para 1 (emprestado)
    $stmt2 = $conn->prepare("UPDATE livros SET status = 1 WHERE id_livro = ?");
    $stmt2->bind_param("i", $id_livro);
    $stmt2->execute();

    echo "Livro emprestado com sucesso!";
} catch (mysqli_sql_exception $e) {
    echo "Erro: " . $e->getMessage();
}

$conn->close();
?>
