<?php
// Configuração da conexão com o banco de dados
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'bd_scriptorium';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$sql = "SELECT id_usuario, nome_usuario, pontos_usuario
        FROM usuarios
        ORDER BY pontos_usuario DESC
        LIMIT 10";

$result = $conn->query($sql);

$rankingHTML = "";

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rankingHTML .= "<p>ID: {$row['id_usuario']} - Nome: {$row['nome_usuario']} - Pontos: {$row['pontos_usuario']}</p>";
    }
} else {
    $rankingHTML = "<p>Nenhum usuário encontrado.</p>";
}

$conn->close();

echo $rankingHTML;
?>


