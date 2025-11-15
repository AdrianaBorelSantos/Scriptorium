<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    http_response_code(401); // Não autorizado
    echo json_encode(["erro" => "Não logado"]);
    exit();
}

// Conectar ao banco de dados
$host = '127.0.0.1';
$username = 'root';
$password = '';
$dbname = 'bd_scriptorium';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["erro" => "Erro na conexão com o banco de dados"]);
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Consulta ao banco para buscar nome e pontos
$sql = "SELECT nome_usuario, pontos_usuario FROM usuarios WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    echo json_encode([
        "nome" => $row['nome_usuario'],
        "pontos" => $row['pontos_usuario']
    ]);
} else {
    http_response_code(404);
    echo json_encode(["erro" => "Usuário não encontrado"]);
}

$conn->close();
