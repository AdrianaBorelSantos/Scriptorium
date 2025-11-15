<?php
// Conexão com o banco de dados
$host = "localhost";
$user = "root";
$password = ""; // Altere se necessário
$db = "bd_scriptorium";

// Conectar
$conn = new mysqli($host, $user, $password, $db);

// Verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Verifica envio do formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recebe os dados
    $titulo = trim($_POST['titulo'] ?? '');
    $genero = trim($_POST['genero'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $paginas = intval($_POST['paginas'] ?? 0);
    $idade_minima = intval($_POST['idade_minima'] ?? 0);
    $capa = trim($_POST['capa'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $observacao = trim($_POST['observacao'] ?? '');
    $pontos = 250;
    $status = 0;

    // Validação simples
    if ($titulo && $autor && $paginas && $idade_minima && $capa && $isbn) {
        // Prepara e executa
        $stmt = $conn->prepare("INSERT INTO livros (isbn_livro, titulo_livro, autor_livro, paginas_livro, capa_livro, idade_minima, pontos_livro, status, observacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssississ", $isbn, $titulo, $autor, $paginas, $capa, $idade_minima, $pontos, $status, $observacao);

        if ($stmt->execute()) {
            echo "<script>alert('Livro adicionado com sucesso!'); window.location.href='/Scriptorium/adicionar.html';</script>";
        } else {
            echo "<script>alert('Erro ao adicionar livro: " . $stmt->error . "'); window.history.back();</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Por favor, preencha todos os campos obrigatórios.'); window.history.back();</script>";
    }
}

$conn->close();
?>

