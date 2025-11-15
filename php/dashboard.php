<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['id_usuario'])) {
    die("Acesso negado. Faça login primeiro.");
}

// Conexão com o banco de dados
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "bd_scriptorium";

$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$idUsuarioLogado = $_SESSION['id_usuario'];

// Busca dados do usuário logado
$sqlUsuario = "SELECT nome_usuario, pontos_usuario FROM usuarios WHERE id_usuario = ?";
$stmtUsuario = $conn->prepare($sqlUsuario);
$stmtUsuario->bind_param("i", $idUsuarioLogado);
$stmtUsuario->execute();
$resultUsuario = $stmtUsuario->get_result();

if ($resultUsuario->num_rows === 0) {
    die("Usuário não encontrado.");
}

$usuario = $resultUsuario->fetch_assoc();

// Busca os 3 primeiros do ranking
$sqlTop3 = "SELECT nome_usuario, pontos_usuario FROM usuarios ORDER BY pontos_usuario DESC LIMIT 3";
$resultTop3 = $conn->query($sqlTop3);

// Busca a posição do usuário logado
$sqlRanking = "SELECT id_usuario FROM usuarios ORDER BY pontos_usuario DESC";
$resultRanking = $conn->query($sqlRanking);

$posicao = 0;
while ($row = $resultRanking->fetch_assoc()) {
    $posicao++;
    if ($row['id_usuario'] == $idUsuarioLogado) {
        break;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ranking - Scriptorium</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9; }
        h1 { color: #333; }
        .ranking, .usuario-logado { margin-bottom: 30px; }
        table { width: 100%; max-width: 500px; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>

    <div class="usuario-logado">
        <h2>Você está logado como:</h2>
        <p><strong>Nome:</strong> <?= htmlspecialchars($usuario['nome_usuario']) ?></p>
        <p><strong>Pontuação:</strong> <?= $usuario['pontos_usuario'] ?> pontos</p>
        <p><strong>Posição no ranking:</strong> <?= $posicao ?>º lugar</p>
    </div>

    <div class="ranking">
        <h2>🏆 Top 3 do Ranking</h2>
        <table>
            <tr>
                <th>Posição</th>
                <th>Usuário</th>
                <th>Pontuação</th>
            </tr>
            <?php
            $colocacao = 1;
            while ($row = $resultTop3->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $colocacao ?>º</td>
                    <td><?= htmlspecialchars($row['nome_usuario']) ?></td>
                    <td><?= $row['pontos_usuario'] ?></td>
                </tr>
            <?php
                $colocacao++;
            endwhile;
            ?>
        </table>
    </div>

</body>
</html>

<?php
// Fecha conexões
$stmtUsuario->close();
$conn->close();
?>
