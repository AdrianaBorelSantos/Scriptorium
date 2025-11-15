<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['nivel_usuario'] != 2) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Scriptorium/adicionar.css">
    <link rel="shortcut icon" href="/Scriptoriuim/imagens/favicon.png" type="image/x-icon">
    <title>Scriptorium: Adicionar</title>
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
            <div class="tela">
                <div class="telasuperior">
                    <div><h2>Adicionar</h2></div>
                    <div><a href="paineladm.php"><h3 class="botaovoltar">Voltar</h3></a></div>
                </div>

                <!-- Formulário começa aqui -->
                <div class="telaconteudo">
                    <form method="POST" action="/Scriptorium/php/adicionar_livro.php">
                        <div class="boxalinhamento">
                            <div class="box1">
                                <label class="labelcss">Título</label>
                                <input type="text" name="titulo" class="tituloinput" required>
                            </div>
                            <div class="box1">
                                <label class="labelcss">Gênero</label>
                                <input type="text" name="genero">
                            </div>
                        </div>

                        <div class="box1">
                            <label class="labelcss">Autor</label>
                            <input type="text" name="autor" class="autorinput" required>
                        </div>

                        <div class="boxalinhamento">
                            <div class="box1">
                                <label class="labelcss">Páginas</label>
                                <input type="number" name="paginas" required>
                            </div>
                            <div class="box1">
                                <label class="labelcss">Idade Min.</label>
                                <input type="number" name="idade_minima" required>
                            </div>
                            <div class="box1">
                                <label class="labelcss">Capa</label>
                                <input type="text" name="capa" required>
                            </div>
                            <div class="box1">
                                <label class="labelcss">ISBN</label>
                                <input type="text" name="isbn" required>
                            </div>
                        </div>

                        <div class="boxalinhamento">
                            <div class="box1">
                                <label class="labelcsstxt">Observações</label>
                                <textarea name="observacao"></textarea>
                            </div>
                            <button type="submit"><h1>+</h1></button>
                        </div>
                    </form>
                </div>
                <!-- Formulário termina aqui -->
            </div>
        </div>
    </main>
</body>
</html>

