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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/Scriptorium/usuariosadm.css" />
    <link rel="shortcut icon" href="/Scriptorium/imagens/favicon.png" type="image/x-icon" />
    <title>Scriptorium: Usuários</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil"><img src="/Scriptorium/imagens/imguser.png" alt="Usuário" width="80%" /></div>
            <div class="caixabotoes">
                <a href="paineladm.php"><div class="botao"><h3>Painel</h3></div></a>
                <a href="buscalivro1.php"><div class="botao"><h3>Livros</h3></div></a>
                <a href="usuariosadm1.php"><div class="botaoselect"><h3>Usuários</h3></div></a>
                <a href="rankingadm1.php"><div class="botao"><h3>Ranking</h3></div></a>
                <a href="/Scriptorium/index.html"><div class="botao"><h3>Sair</h3></div></a>
            </div>
            <div><p>Versão 1.0</p></div>
        </div>

        <div class="colunadireita">
            <div class="linhasuperior">
                <div class="boxnomeuser">
                    <h4>ADM.: <?php echo htmlspecialchars($_SESSION['nome_usuario']); ?></h4>
            </div>
                <div class="boxpontos">
                    <img src="/Scriptorium/imagens/star.png" alt="Estrela" width="20" />
                    <h3><?php echo number_format($_SESSION['pontos_usuario'], 0, ',', '.'); ?></h3>
                </div>
            </div>

            <div class="telabusca">
                <h3>Usuários Cadastrados</h3>

                <!-- Formulário de Busca -->
                <div class="busca">
                    <input type="text" id="busca" placeholder="Digite o nome ou email para buscar..." />
                    <img src="/Scriptorium/imagens/buscarimg.png" alt="Buscar" onclick="buscarUsuarios()" />
                </div>

                <!-- Tabela de Usuários -->
                <table class="tabela-usuarios">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Nível</th>
                            <th>Email</th>
                            <th>Nascimento</th>
                            <th>Pontos</th>
                        </tr>
                    </thead>
                    <tbody id="usuarios-list">
                        <!-- Conteúdo gerado dinamicamente via PHP -->
                    </tbody>
                </table>

                <!-- Navegação de Páginas -->
                <div class="paginacao" id="paginacao">
                    <!-- Links de navegação de página gerados via PHP -->
                </div>
            </div>
        </div>
    </main>

    <script>
        const buscaInput = document.getElementById('busca');
        const usuariosList = document.getElementById('usuarios-list');
        const paginacaoDiv = document.getElementById('paginacao');
        let paginaAtual = 1;

        // Função para carregar os usuários com a busca e paginação
        function buscarUsuarios() {
            const termoBusca = buscaInput.value;
            const url = `listar_usuarios.php?busca=${encodeURIComponent(termoBusca)}&page=${paginaAtual}`;

            fetch(url)
                .then(response => response.json())
                .then(dados => {
                    const usuarios = dados.usuarios;
                    const totalPages = dados.total_pages;

                    // Atualiza a lista de usuários
                    usuariosList.innerHTML = '';
                    if (usuarios.length === 0) {
                        usuariosList.innerHTML = '<tr><td colspan="6">Nenhum usuário encontrado.</td></tr>';
                    } else {
                        usuarios.forEach(usuario => {
                            usuariosList.innerHTML += `
                                <tr>
                                    <td>${usuario.id_usuario}</td>
                                    <td>${usuario.nome_usuario}</td>
                                    <td>${usuario.nivel_usuario === 2 ? 'Administrador' : 'Usuário'}</td>
                                    <td>${usuario.email_usuario}</td>
                                    <td>${usuario.nascimento_usuario}</td>
                                    <td>${usuario.pontos_usuario}</td>
                                </tr>
                            `;
                        });
                    }

                    // Atualiza a navegação de páginas
                    paginacaoDiv.innerHTML = '';
                    for (let i = 1; i <= totalPages; i++) {
                        const ativo = (i === paginaAtual) ? 'ativo' : '';
                        paginacaoDiv.innerHTML += `<button class="btn-pagina ${ativo}" onclick="irParaPagina(${i})">${i}</button>`;
                    }
                })
                .catch(err => console.error('Erro ao buscar usuários:', err));
        }

        // Função para ir para uma página específica
        function irParaPagina(page) {
            paginaAtual = page;
            buscarUsuarios();
        }

        // Chama a função de busca ao carregar a página
        window.addEventListener('DOMContentLoaded', buscarUsuarios);
    </script>
</body>
</html>
