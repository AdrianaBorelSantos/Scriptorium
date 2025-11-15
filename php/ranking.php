<?php
session_start();

// Simulação de login (remover em produção)
if (!isset($_SESSION['id_usuario'])) {
    $_SESSION['id_usuario'] = 1; // exemplo de usuário logado
}

$idLogado = $_SESSION['id_usuario'];

// Conexão com banco
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "bd_scriptorium";

$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Buscar dados do usuário logado
$sqlUser = $conn->prepare("SELECT nome_usuario, pontos_usuario FROM usuarios WHERE id_usuario = ?");
$sqlUser->bind_param("i", $idLogado);
$sqlUser->execute();
$resUser = $sqlUser->get_result();
$usuarioLogado = $resUser->fetch_assoc();

// Buscar ranking completo
$sqlRanking = "SELECT id_usuario, nome_usuario, pontos_usuario FROM usuarios ORDER BY pontos_usuario DESC";
$resRanking = $conn->query($sqlRanking);

$ranking = [];
$posicao = 1;
$posicaoLogado = null;
$pontosLogado = null;

if ($resRanking) {
    while ($row = $resRanking->fetch_assoc()) {
        $row['posicao'] = $posicao;
        if ($row['id_usuario'] == $idLogado) {
            $posicaoLogado = $posicao;
            $pontosLogado = $row['pontos_usuario'];
        }
        $ranking[] = $row;
        $posicao++;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Scriptorium/ranking.css">
    <link rel="shortcut icon" href="/Scriptorium/imagens/favicon.png" type="image/x-icon">
    <title>Scriptorium: Ranking</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil"><img src="/Scriptorium/imagens/imguser.png" alt="" width="80%"></div>
            <div class="caixabotoes">
                <a href="painelusuario.php"><div class="botao"><h3>Meus Livros</h3></div></a>
                <a href="buscalivro.php"><div class="botao"><h3>Buscar Livros</h3></div></a>
                <a href="ranking.php"><div class="botaoselect"><h3>Ranking</h3></div></a>
                <a href="suporte.php"><div class="botao"><h3>Suporte</h3></div></a>
                <a href="/Scriptorium/login.html"><div class="botao"><h3>Sair</h3></div></a>
            </div>
            <div class="colunaesquerdap"><p>.</p></div> 
            <div class="colunaesquerdap"><p>.</p></div> 
            <div class="colunaesquerdap"><p>.</p></div>  
            <div class="colunaesquerdap"><p>.</p></div> 
            <div class="colunaesquerdap"><p>.</p></div>           
            <div><p>Versão 1.0</p></div>
        </div>
        <div class="colunadireita">
            <div class="linhasuperior">
                <div class="boxnomeuser">
                    <h4>Usuário:</h4>
                    <p><?= htmlspecialchars($usuarioLogado['nome_usuario'] ?? 'Desconhecido') ?></p>
                </div>
                <div class="boxpontos">
                    <img src="/Scriptorium/imagens/star.png" alt="" width="20">
                    <h3><?= number_format($usuarioLogado['pontos_usuario'] ?? 0, 0, ',', '.') ?></h3>
                </div>
            </div>
            <div class="telabusca">
                <h2>Ranking</h2>

                <div class="resultado">
                    <h3>Top 5 Usuários</h3>
                    <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th>Posição</th>
                                <th>Usuário</th>
                                <th>Pontuação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $maxExibir = 5;
                            for ($i = 0; $i < count($ranking) && $i < $maxExibir; $i++):
                                $user = $ranking[$i];
                            ?>
                                <tr <?= $user['id_usuario'] == $idLogado ? 'style="background-color:#dfd;"' : '' ?>>
                                    <td><?= $user['posicao'] ?>º</td>
                                    <td><?= htmlspecialchars($user['nome_usuario']) ?></td>
                                    <td><?= number_format($user['pontos_usuario'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>

                    <br>
                    <h4>Sua Posição</h4>
                    <?php if ($posicaoLogado): ?>
                        <p><?= $posicaoLogado ?>º lugar - <?= number_format($pontosLogado, 0, ',', '.') ?> pontos</p>
                    <?php else: ?>
                        <p>Você ainda não está no ranking.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
