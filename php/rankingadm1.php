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
    <link rel="stylesheet" href="/Scriptorium/rankingadm.css"> <!-- EDITAR -->
    <link rel="shortcut icon" href="/Scriptorium/imagens/favicon.png" type="image/x-icon">
    <title>Scriptorium: Ranking</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil"><img src="Scripotrium/imagens/imguser.png" alt="" width="80%"></div>
            <div class="caixabotoes">
            <div class="colunaesquerdap"><p>.</p></div> 
                <a href="paineladm.php"><div class="botao">
                    <h3>Painel</h3>
                </div></a>
                <a href="buscalivro1.php"><div class="botao">
                    <h3>Livros</h3>
                </div></a>
                <a href="usuariosadm1.phpl"><div class="botao">
                    <h3>Usuários</h3>
                </div></a>
                <a href="rankingadm1"><div class="botaoselect">
                    <h3>Ranking</h3>
                </div></a>
                <a href="/Scriptorium/index.html"><div class="botao">
                    <h3>Sair</h3>
                </div></a>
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
                <h2>Ranking</h2>
                <div class="resultado"></div>
               
            </div>
        </div>
    </main>
<script>
    window.onload = function() {
        fetch('rankingadm.php')
            .then(response => response.text())
            .then(data => {
                document.querySelector('.resultado').innerHTML = data;
            })
            .catch(error => {
                document.querySelector('.resultado').innerHTML = "<p>Erro ao carregar ranking.</p>";
                console.error("Erro:", error);
            });
    };
</script>

</body>
</html>


