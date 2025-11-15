<?php
session_start();
require_once 'conexao.php';

// Verifica se usuário está logado
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.html');
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Buscar dados do usuário logado
$stmt = $pdo->prepare("SELECT nome_usuario, pontos_usuario, email_usuario FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$usuario = $stmt->fetch();

if (!$usuario) {
    die("Usuário não encontrado.");
}

// Tratar envio do formulário
$mensagem_sucesso = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assunto = trim($_POST['assunto']);
    $conteudo = trim($_POST['conteudo']);
    
    if ($assunto && $conteudo) {
        // Inserir mensagem na tabela suporte
        $insert = $pdo->prepare("INSERT INTO suporte (id_usuario, email, assunto, conteudo) VALUES (?, ?, ?, ?)");
        $insert->execute([
            $id_usuario,
            $usuario['email_usuario'],
            $assunto,
            $conteudo
        ]);
        $mensagem_sucesso = "Mensagem enviada com sucesso!";
    } else {
        $mensagem_sucesso = "Por favor, preencha todos os campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/Scriptorium/suporte.css" />
    <link rel="shortcut icon" href="/Scriptorium/imagens/favicon.png" type="image/x-icon" />
    <title>Scriptorium: Suporte</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil"><img src="/Scriptorium/imagens/imguser.png" alt="Usuário" width="80%"></div>
            <div class="caixabotoes">
                <a href="painelusuario.php"><div class="botao"><h3>Meus Livros</h3></div></a>
                <a href="buscalivro.php"><div class="botao"><h3>Buscar Livros</h3></div></a>
                <a href="ranking.php"><div class="botao"><h3>Ranking</h3></div></a>
                <a href="suporte.php"><div class="botaoselect"><h3>Suporte</h3></div></a>
                <a href="/Scriptorium/index.html"><div class="botao"><h3>Sair</h3></div></a>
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
                <div class="boxnomeuser"><h4>Usuário: <?php echo htmlspecialchars($usuario['nome_usuario']); ?></h4></div>
                <div class="boxpontos">
                    <img src="imagens/star.png" alt="Pontos" width="20" />
                    <h3><?php echo number_format($usuario['pontos_usuario'], 0, ',', '.'); ?></h3>
                </div>
            </div>
            <div class="telabusca">
                <h3>Suporte</h3>
                <?php if ($mensagem_sucesso): ?>
                    <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($mensagem_sucesso); ?></p>
                <?php endif; ?>
                <div class="resultado">
                    <form id="formularioMensagem" method="POST" action="">
                        <label for="assunto">Assunto:</label>
                        <input type="text" id="assunto" name="assunto" required />
                        <label for="conteudo">Mensagem:</label>
                        <textarea id="conteudo" name="conteudo" rows="6" required></textarea>
                        <button type="submit">Enviar Mensagem</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
