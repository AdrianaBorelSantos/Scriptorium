<?php
// get_livro.php
$mysqli = new mysqli("localhost", "root", "", "bd_scriptorium");

if ($mysqli->connect_errno) {
    echo json_encode(["erro" => "Falha na conexão"]);
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $mysqli->prepare("SELECT * FROM livros WHERE id_livro = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($livro = $resultado->fetch_assoc()) {
        echo json_encode($livro);
    } else {
        echo json_encode(["erro" => "Livro não encontrado"]);
    }
}
?>
