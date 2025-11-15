<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['nivel_usuario'] != 2) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Scriptorium/paineladm.css">
    <link rel="shortcut icon" href="/Scriptorium/imagens/favicon.png" type="image/x-icon">
    <title>Scriptorium: Administrador</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil"><img src="/Scriptorium/imagens/imguser.png" alt="" width="80%"></div>
            <div class="caixabotoes">
                <div class="colunaesquerdap"><p>.</p></div> 
                <a href="paineladm.php"><div class="botaoselect"><h3>Painel</h3></div></a>
                <a href="buscalivro1.php"><div class="botao"><h3>Livros</h3></div></a>
                <a href="usuariosadm1.php"><div class="botao"><h3>Usuários</h3></div></a>
                <a href="rankingadm1.php"><div class="botao"><h3>Ranking</h3></div></a>
                <a href="/Scriptorium/index.html"><div class="botao"><h3>Sair</h3></div></a>
            </div>
            <div class="colunaesquerdap"><p>.</p></div> 
            <div class="colunaesquerdap"><p>.</p></div>  
            <div class="colunaesquerdap"><p>.</p></div> 
            <div class="colunaesquerdap"><p>.</p></div>           
            <div><p>Versão 1.0</p></div>
        </div>
        <div class="colunadireita">
            <div class="linhasuperior">
                <div class="boxnomeuser">
                    <h4>ADM.: <?php echo htmlspecialchars($_SESSION['nome_usuario']); ?></h4>
                </div>
                <div class="boxpontos">
                    <img src="/Scriptorium/imagens/star.png" alt="" width="20">
                    <h3><?php echo number_format($_SESSION['pontos_usuario'], 0, ',', '.'); ?></h3>
                </div>
            </div>
            <div class="telabusca">
                <div class="botoesgestao">
                    <a href="adicionar1.php"><div class="botaosup"><h3>Adicionar</h3></div></a>
                    <a href="alterar1.php"><div class="botaosup"><h3>Alterar</h3></div></a>
                    <a href="remover1.php"><div class="botaosup"><h3>Remover</h3></div></a>
                </div>
                <hr>
                <h5>Eventos</h5>
                <div class="eventosusuarios"></div>
                <h5>Mensagens</h5>
                <div class="resultado"></div>
            </div>
        </div>
    </main>

<script>
window.onload = function() {
    fetch('evento.php')
        .then(response => response.text())
        .then(data => {
            document.querySelector('.eventosusuarios').innerHTML = data;
        });

    fetch('mensagens.php')
        .then(response => response.text())
        .then(data => {
            document.querySelector('.resultado').innerHTML = data;
        });
};
</script>
</body>
</html>
