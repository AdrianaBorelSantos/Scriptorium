<?php
session_start();
if (!isset($_SESSION['id_usuario'])) exit();

$host = '127.0.0.1';
$username = 'root';
$password = '';
$dbname = 'bd_scriptorium';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) die("Erro na conexão");

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$like = '%' . $query . '%';

$sql_total = "SELECT COUNT(*) as total FROM livros WHERE status = 0 AND (titulo_livro LIKE ? OR autor_livro LIKE ?)";
$stmt_total = $conn->prepare($sql_total);
$stmt_total->bind_param('ss', $like, $like);
$stmt_total->execute();
$total = $stmt_total->get_result()->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);

$sql = "SELECT * FROM livros WHERE status = 0 AND (titulo_livro LIKE ? OR autor_livro LIKE ?) LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssii', $like, $like, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

echo "<table>";
echo "<tr><th>Título</th><th>Autor</th><th>Páginas</th><th>Ação</th></tr>";
if ($result->num_rows > 0) {
    while ($livro = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($livro['titulo_livro']) . "</td>";
        echo "<td>" . htmlspecialchars($livro['autor_livro']) . "</td>";
        echo "<td>" . $livro['paginas_livro'] . "</td>";
        echo "<td><button class='btn-emprestar' data-id='{$livro['id_livro']}'>Emprestar</button></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>Nenhum livro encontrado.</td></tr>";
}
echo "</table>";

if ($totalPages > 1) {
    echo "<div class='paginacao'>";
    for ($i = 1; $i <= $totalPages; $i++) {
        $class = ($i == $page) ? 'pagina-atual' : '';
        echo "<button class='pagina $class' data-pagina='$i'>$i</button> ";
    }
    echo "</div>";
}

$conn->close();
?>

