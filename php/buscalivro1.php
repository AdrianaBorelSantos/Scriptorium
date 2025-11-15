<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['nome_usuario'])) {
    header("Location: /Scriptorium/index.html?msg=" . urlencode("Faça login primeiro!"));
    exit();
}

// Pega os dados da sessão
$nome_usuario   = $_SESSION['nome_usuario'];
$pontos_usuario = $_SESSION['pontos_usuario'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/Scriptorium/buscalivroadm.css" />
    <link rel="shortcut icon" href="/Scriptorium/imagens/favicon.png" type="image/x-icon" />
    <title>Scriptorium: Livros</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil">
                <img src="/Scriptorium/imagens/imguser.png" alt="Usuário" width="80%" />
            </div>

            <div class="caixabotoes">
                <div class="colunaesquerdap"><p>.</p></div>
                <a href="paineladm.php"><div class="botao"><h3>Painel</h3></div></a>
                <a href="buscalivro1.php"><div class="botaoselect"><h3>Livros</h3></div></a>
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
                    <h4>Adm.: <?php echo htmlspecialchars($nome_usuario); ?></h4>
                </div>
                <div class="boxpontos">
                    <img src="/Scriptorium/imagens/star.png" alt="Estrela" width="20" />
                    <h3><?php echo number_format($pontos_usuario, 0, ',', '.'); ?></h3>
                </div>
            </div>

            <div class="telabusca">
                <div class="busca">
                    <input type="text" name="busca" id="campobusca" placeholder="Digite sua busca aqui..." />
                    <img src="imagens/buscarimg.png" alt="Buscar" />
                </div>
                <div class="resultado"></div>
            </div>
        </div>
    </main>

    <script>
        const inputBusca = document.getElementById("campobusca");
        const resultadoDiv = document.querySelector(".resultado");

        let paginaAtual = 1;

        function buscarLivros(termo = "", page = 1) {
            fetch(`listar_livros.php?busca=${encodeURIComponent(termo)}&page=${page}`)
                .then(res => res.text())
                .then(html => {
                    resultadoDiv.innerHTML = html;

                    // Adiciona eventos aos botões da paginação
                    const botoesPagina = resultadoDiv.querySelectorAll(".btn-pagina");
                    botoesPagina.forEach(btn => {
                        btn.addEventListener("click", () => {
                            const novaPagina = parseInt(btn.getAttribute("data-page"));
                            paginaAtual = novaPagina;
                            buscarLivros(inputBusca.value, paginaAtual);
                        });
                    });
                })
                .catch(err => {
                    resultadoDiv.innerHTML = "<p>Erro ao buscar livros.</p>";
                    console.error("Erro:", err);
                });
        }

        // Busca inicial ao carregar a página
        window.addEventListener("DOMContentLoaded", () => buscarLivros());

        // Busca conforme digita
        inputBusca.addEventListener("input", () => {
            paginaAtual = 1; // Reseta para primeira página ao mudar o termo
            buscarLivros(inputBusca.value, paginaAtual);
        });
    </script>
</body>
</html>
