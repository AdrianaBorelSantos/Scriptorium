<?php
session_start();
require_once "conexao.php"; // Arquivo de conexão com o BD

if (!isset($_SESSION['id_usuario'])) {
    http_response_code(401);
    echo json_encode(["erro" => "Usuário não autenticado"]);
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// PARÂMETROS DE PAGINAÇÃO (com valores padrão)
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 3;
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;

// LIVROS EMPRESTADOS (ativos)
$sql_emprestimos = "
    SELECT e.id_emprestimo, l.titulo_livro, l.autor_livro, e.data_emprestimo
    FROM emprestimos e
    JOIN livros l ON e.id_livro = l.id_livro
    WHERE e.id_usuario = ? AND l.status = 1
";
$stmt = $conn->prepare($sql_emprestimos);
$stmt->execute([$id_usuario]);
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// HISTÓRICO DE DEVOLUÇÕES COM PAGINAÇÃO
$sql_devolucoes = "
    SELECT l.titulo_livro, e.data_emprestimo, d.data_devolucao
    FROM devolucoes d
    JOIN emprestimos e ON d.id_emprestimo = e.id_emprestimo
    JOIN livros l ON d.id_livro = l.id_livro
    WHERE d.id_usuario = ?
    ORDER BY d.data_devolucao DESC
    LIMIT ? OFFSET ?
";
$stmt = $conn->prepare($sql_devolucoes);
$stmt->bindValue(1, $id_usuario, PDO::PARAM_INT);
$stmt->bindValue(2, $limit, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$historico = $stmt->fetchAll(PDO::FETCH_ASSOC);

// TOTAL de registros no histórico (para paginação)
$sql_total = "SELECT COUNT(*) as total FROM devolucoes WHERE id_usuario = ?";
$stmt = $conn->prepare($sql_total);
$stmt->execute([$id_usuario]);
$total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Retorno JSON com livros, histórico e total
echo json_encode([
    "livros" => $livros,
    "historico" => $historico,
    "total_historico" => intval($total)
]);
