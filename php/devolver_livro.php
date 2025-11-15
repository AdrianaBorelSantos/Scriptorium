<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['id_usuario']) || !isset($_POST['id_emprestimo'])) {
    http_response_code(400);
    echo json_encode(["erro" => "Parâmetros inválidos."]);
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$id_emprestimo = $_POST['id_emprestimo'];

// Buscar ID do livro referente ao empréstimo
$stmt = $conn->prepare("SELECT id_livro FROM emprestimos WHERE id_emprestimo = ?");
$stmt->execute([$id_emprestimo]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    http_response_code(404);
    echo json_encode(["erro" => "Empréstimo não encontrado."]);
    exit;
}

// Inserir devolução (trigger cuida do resto)
$stmt = $conn->prepare("
    INSERT INTO devolucoes (id_usuario, id_livro, data_devolucao, id_emprestimo)
    VALUES (?, ?, NOW(), ?)
");
$stmt->execute([$id_usuario, $livro['id_livro'], $id_emprestimo]);

echo json_encode(["sucesso" => true]);
?>
