<?php
// Ajuste para o seu banco
$host = "127.0.0.1";
$db   = "bd_scriptorium";
$user = "root";
$pass = "";

function redirecionarComMsg($msg, $tipo = "sucesso") {
    header("Location:/Scriptorium/remover.html?msg=" . urlencode($msg) . "&tipo=" . urlencode($tipo));
    exit();
}

$id_livro = isset($_POST['id_livro']) ? intval($_POST['id_livro']) : 0;
$acao = isset($_POST['acao']) ? $_POST['acao'] : "";

if ($id_livro <= 0) {
    redirecionarComMsg("ID inválido.", "erro");
}

if ($acao !== "remover" && $acao !== "suspender") {
    redirecionarComMsg("Ação inválida.", "erro");
}

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    redirecionarComMsg("Erro na conexão com o banco: " . $conn->connect_error, "erro");
}

if ($acao === "remover") {
    $sql = "DELETE FROM livros WHERE id_livro = ?";
} else {
    $sql = "UPDATE livros SET status = 2 WHERE id_livro = ?";
}

$stmt = $conn->prepare($sql);
if (!$stmt) {
    redirecionarComMsg("Erro na preparação da consulta.", "erro");
}

$stmt->bind_param("i", $id_livro);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    if ($acao === "remover") {
        redirecionarComMsg("Livro removido com sucesso!", "sucesso");
    } else {
        redirecionarComMsg("Livro suspenso com sucesso!", "sucesso");
    }
} else {
    if ($acao === "remover") {
        redirecionarComMsg("Livro não encontrado ou não foi possível remover.", "erro");
    } else {
        redirecionarComMsg("Livro não encontrado ou não foi possível suspender.", "erro");
    }
}

$stmt->close();
$conn->close();
