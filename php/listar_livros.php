<?php
// Conexão com o banco
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "bd_scriptorium";

$con = new mysqli($host, $usuario, $senha, $banco);
if ($con->connect_error) {
    die("Erro na conexão: " . $con->connect_error);
}
$con->set_charset("utf8mb4");

// Parâmetros de busca e paginação
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$limit = 6;
$offset = ($page - 1) * $limit;

// Contar total de resultados para paginação
$busca_param = "%$busca%";
$count_stmt = $con->prepare("SELECT COUNT(*) as total FROM livros WHERE titulo_livro LIKE ? OR autor_livro LIKE ?");
$count_stmt->bind_param("ss", $busca_param, $busca_param);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total / $limit);
$count_stmt->close();


// Buscar livros (com paginação) ordenando pelo ID crescente
$sql = "SELECT * FROM livros WHERE titulo_livro LIKE ? OR autor_livro LIKE ? ORDER BY id_livro ASC LIMIT $limit OFFSET $offset";
$stmt = $con->prepare($sql);
$stmt->bind_param("ss", $busca_param, $busca_param);
$stmt->execute();
$result = $stmt->get_result();

// Exibir resultados
if ($result->num_rows > 0) {
    echo "<table class='tabela-livros' border='1' cellpadding='8' cellspacing='0'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>ID</th>"; // ✅ ID adicionado aqui
    echo "<th>Título</th>";
    echo "<th>Autor</th>";
    echo "<th>ISBN</th>";
    echo "<th>Páginas</th>";
    echo "<th>Capa</th>";
    echo "<th>Idade Mínima</th>";
    echo "<th>Pontos</th>";
    echo "<th>Status</th>";
    echo "<th>Observação</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($livro = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . (int)$livro['id_livro'] . "</td>"; // ✅ ID mostrado aqui
        echo "<td>" . htmlspecialchars($livro['titulo_livro']) . "</td>";
        echo "<td>" . htmlspecialchars($livro['autor_livro']) . "</td>";
        echo "<td>" . htmlspecialchars($livro['isbn_livro']) . "</td>";
        echo "<td>" . (int)$livro['paginas_livro'] . "</td>";
        echo "<td>" . htmlspecialchars($livro['capa_livro']) . "</td>";
        echo "<td>" . (int)$livro['idade_minima'] . "+</td>";
        echo "<td>" . (int)$livro['pontos_livro'] . "</td>";
        echo "<td>" . ($livro['status'] == 1 ? 'Ativo' : 'Inativo') . "</td>";
        echo "<td>" . (!empty($livro['observacao']) ? htmlspecialchars($livro['observacao']) : "Nenhuma") . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";

    // Paginação
    echo "<div class='paginacao'>";
    if ($page > 1) {
        echo "<button class='btn-pagina' data-page='" . ($page - 1) . "'>&laquo; Anterior</button>";
    }
    for ($p = 1; $p <= $total_pages; $p++) {
        $ativo = ($p == $page) ? "ativo" : "";
        echo "<button class='btn-pagina $ativo' data-page='$p'>$p</button>";
    }
    if ($page < $total_pages) {
        echo "<button class='btn-pagina' data-page='" . ($page + 1) . "'>Próximo &raquo;</button>";
    }
    echo "</div>";

} else {
    echo "<p>Nenhum livro encontrado.</p>";
}

// Fechar conexão
$stmt->close();
$con->close();
?>
