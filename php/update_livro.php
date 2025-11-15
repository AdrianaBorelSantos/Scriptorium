<?php
// update_livro.php
$mysqli = new mysqli("localhost", "root", "", "bd_scriptorium");

if ($mysqli->connect_errno) {
    die("Erro na conexão: " . $mysqli->connect_error);
}

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $stmt = $mysqli->prepare("UPDATE livros SET 
        isbn_livro = ?, 
        titulo_livro = ?, 
        autor_livro = ?, 
        paginas_livro = ?, 
        capa_livro = ?, 
        idade_minima = ?, 
        observacao = ? 
        WHERE id_livro = ?");
        
    $stmt->bind_param("sssisssi", 
        $data['isbn_livro'],
        $data['titulo_livro'],
        $data['autor_livro'],
        $data['paginas_livro'],
        $data['capa_livro'],
        $data['idade_minima'],
        $data['observacao'],
        $data['id_livro']
    );

    if ($stmt->execute()) {
        echo json_encode(["sucesso" => true]);
    } else {
        echo json_encode(["erro" => "Erro ao atualizar"]);
    }
}
?>
