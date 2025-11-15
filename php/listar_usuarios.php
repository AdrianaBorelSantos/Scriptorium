<?php
// Inicia a conexão com o banco de dados
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'bd_scriptorium';

$conn = new mysqli($host, $user, $password, $dbname);

// Verifica se a conexão foi bem-sucedida
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Definindo os parâmetros da busca e paginação
$pagina_atual = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$termo_busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$itens_por_pagina = 6; // Quantos usuários por página

// Calcula o offset para a consulta
$offset = ($pagina_atual - 1) * $itens_por_pagina;

// Prepara a consulta SQL com base no termo de busca
$sql_busca = "SELECT * FROM usuarios WHERE nome_usuario LIKE ? OR email_usuario LIKE ? ORDER BY id_usuario LIMIT ?, ?";
$stmt = $conn->prepare($sql_busca);
$termo_busca_completo = "%" . $termo_busca . "%";
$stmt->bind_param('ssii', $termo_busca_completo, $termo_busca_completo, $offset, $itens_por_pagina);

// Executa a consulta
$stmt->execute();
$result = $stmt->get_result();

// Armazena os usuários encontrados
$usuarios = [];
while ($usuario = $result->fetch_assoc()) {
    $usuarios[] = $usuario;
}

// Calcula o número total de páginas
$sql_total = "SELECT COUNT(*) AS total FROM usuarios WHERE nome_usuario LIKE ? OR email_usuario LIKE ?";
$stmt_total = $conn->prepare($sql_total);
$stmt_total->bind_param('ss', $termo_busca_completo, $termo_busca_completo);
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$total_registros = $result_total->fetch_assoc()['total'];

// Calcula o total de páginas
$total_paginas = ceil($total_registros / $itens_por_pagina);

// Prepara a resposta JSON
$response = [
    'usuarios' => $usuarios,
    'total_pages' => $total_paginas
];

// Retorna a resposta como JSON
header('Content-Type: application/json');
echo json_encode($response);

// Fecha a conexão
$stmt->close();
$stmt_total->close();
$conn->close();
?>
