<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Scriptorium/painelusuario.css">
    <link rel="shortcut icon" href="/Scriptorium/imagens/favicon.png" type="image/x-icon">
    <title>Scriptorium: Meus Livros</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil"><img src="imagens/imguser.png" alt="" width="80%"></div>
            <div class="caixabotoes">
                <a href="painelusuario.php"><div class="botaoselect"><h3>Meus Livros</h3></div></a>
                <a href="buscalivro.php"><div class="botao"><h3>Buscar Livros</h3></div></a>
                <a href="ranking.php"><div class="botao"><h3>Ranking</h3></div></a>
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
                    <h4>Usuário: <span id="nomeUsuario">Carregando...</span></h4>
                </div>
                <div class="boxpontos">
                    <img src="/Scriptorium/imagens/star.png" alt="" width="20">
                    <h3><span id="pontosUsuario">0.000</span></h3>
                </div>
            </div>

            <div class="telalivros">
                <h3>Meus Livros</h3>
                <div class="meuslivros"></div>
                <h3>Histórico</h3>
                <div class="historico"></div>
            </div>
        </div>
    </main>

<!-- SCRIPT: Dados do usuário -->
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

<!-- SCRIPT: Livros e Histórico com Paginação -->
<script>
    const LIMITE_HISTORICO = 3;
    let paginaAtual = 1;

    function carregarLivros(pagina = 1) {
        paginaAtual = pagina;
        const offset = (pagina - 1) * LIMITE_HISTORICO;

        fetch(`dados_livros.php?offset=${offset}&limit=${LIMITE_HISTORICO}`)
            .then(res => res.json())
            .then(data => {
                const divLivros = document.querySelector('.meuslivros');
                const divHistorico = document.querySelector('.historico');

                divLivros.innerHTML = '';
                divHistorico.innerHTML = '';

                // LIVROS ATUAIS
                if (data.livros && data.livros.length > 0) {
                    data.livros.forEach(livro => {
                        const div = document.createElement('div');
                        div.classList.add('livro');
                        div.innerHTML = `
                            <p><strong>${livro.titulo_livro}</strong> - ${livro.autor_livro} (Emprestado em: ${livro.data_emprestimo})</p>
                            <button onclick="devolverLivro(${livro.id_emprestimo})">Devolver</button>
                        `;
                        divLivros.appendChild(div);
                    });
                } else {
                    divLivros.innerHTML = '<p>Nenhum livro emprestado no momento.</p>';
                }

                // HISTÓRICO COM PAGINAÇÃO
                if (data.historico && data.historico.length > 0) {
                    data.historico.forEach(item => {
                        const div = document.createElement('div');
                        div.classList.add('historico-item');
                        div.innerHTML = `
                            <p><strong>${item.titulo_livro}</strong> | Empréstimo: ${item.data_emprestimo} | Devolução: ${item.data_devolucao}</p>
                        `;
                        divHistorico.appendChild(div);
                    });

                    renderizarPaginacao(data.total_historico);
                } else {
                    divHistorico.innerHTML = '<p>Nenhum histórico de devoluções.</p>';
                }
            })
            .catch(error => {
                console.error('Erro ao carregar livros:', error);
            });
    }

    function renderizarPaginacao(total) {
        const totalPaginas = Math.ceil(total / LIMITE_HISTORICO);
        const paginacaoContainer = document.createElement('div');
        paginacaoContainer.classList.add('paginacao');

        for (let i = 1; i <= totalPaginas; i++) {
            const botao = document.createElement('button');
            botao.textContent = i;
            if (i === paginaAtual) {
                botao.disabled = true;
            }
            botao.onclick = () => carregarLivros(i);
            paginacaoContainer.appendChild(botao);
        }

        const historico = document.querySelector('.historico');
        historico.appendChild(paginacaoContainer);
    }

    function devolverLivro(id_emprestimo) {
        if (!confirm("Confirmar devolução deste livro?")) return;

        fetch('devolver_livro.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id_emprestimo=' + encodeURIComponent(id_emprestimo)
        })
        .then(res => res.json())
        .then(data => {
            if (data.sucesso) {
                alert('Livro devolvido com sucesso!');
                carregarLivros(paginaAtual); // Atualiza mantendo página atual
            } else {
                alert('Erro ao devolver livro.');
            }
        })
        .catch(err => {
            console.error('Erro:', err);
            alert('Erro na requisição.');
        });
    }

    // Inicial
    carregarLivros();
</script>

</body>
</html>
