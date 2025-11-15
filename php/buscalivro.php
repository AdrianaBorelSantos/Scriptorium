<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location:php/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Scriptorium/buscalivro.css">
    <link rel="shortcut icon" href="/Scriptorium/imagens/favicon.png" type="image/x-icon">
    <title>Scriptorium: Buscar</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil"><img src="Scriptoririum/imagens/imguser.png" alt="" width="80%"></div>
            <div class="caixabotoes">
                <a href="painelusuario.php"><div class="botao"><h3>Meus Livros</h3></div></a>
                <a href="buscalivro.php"><div class="botaoselect"><h3>Buscar Livros</h3></div></a>
                <a href="ranking.php"><div class="botao"><h3>Ranking</h3></div></a>
                <a href="suporte.php"><div class="botao"><h3>Suporte</h3></div></a>
                <a href="/Scriptorium/login.html"><div class="botao"><h3>Sair</h3></div></a>
            </div>
            <div><p>Versão 1.0</p></div>
        </div>

        <div class="colunadireita">
            <div class="linhasuperior">
                <div class="boxnomeuser">
                    <h4>Usuário: <?= htmlspecialchars($_SESSION['nome_usuario']) ?></h4>
                </div>
                <div class="boxpontos">
                    <img src="Scriptorium/imagens/star.png" alt="" width="20">
                    <h3><span id="pontosUsuario">0.000</span></h3>

                </div>
            </div>

            <div class="telabusca">
                <div class="busca">
                    <input type="text" name="campoBusca" id="campoBusca" placeholder="Digite sua busca aqui...">
                    <img src="Scriptorium/imagens/buscarimg.png" alt="">
                </div>
                <div id="resultadoBusca" class="resultado"></div>
            </div>
        </div>
    </main>

<script>
    let paginaAtual = 1;

  function buscarLivros(query = '', pagina = 1) {
    console.log(`Buscando livros: query="${query}", página=${pagina}`);
    fetch(`buscalivros_ajax.php?q=${encodeURIComponent(query)}&page=${pagina}`)
        .then(res => {
            console.log("Resposta HTTP:", res.status);
            return res.text();
        })
        .then(html => {
            console.log("Resposta do AJAX:", html);
            document.getElementById('resultadoBusca').innerHTML = html;
        })
        .catch(err => {
            console.error("Erro no fetch:", err);
        });
}

    buscarLivros();

    document.getElementById('campoBusca').addEventListener('input', function () {
        buscarLivros(this.value, 1);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-emprestar')) {
            const idLivro = e.target.dataset.id;
            fetch('emprestar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id_livro=' + encodeURIComponent(idLivro)
            })
            .then(res => res.text())
            .then(msg => {
                alert(msg);
                const query = document.getElementById('campoBusca').value;
                buscarLivros(query, paginaAtual);
            });
        }

        if (e.target.classList.contains('pagina')) {
            const pagina = parseInt(e.target.dataset.pagina);
            const query = document.getElementById('campoBusca').value;
            buscarLivros(query, pagina);
        }
    });
</script>
<!-- JavaScript para carregar nome e pontos -->
<script>
    fetch('dados_usuario.php')
        .then(response => {
            if (!response.ok) {
                throw new Error("Erro ao carregar dados do usuário");
            }
            return response.json();
        })
        .then(data => {
            document.getElementById('nomeUsuario').textContent = data.nome;
            document.getElementById('pontosUsuario').textContent = data.pontos;
        })
        .catch(error => {
            console.error('Erro ao carregar dados do usuário:', error);
        });
</script>

</body>
</html>
