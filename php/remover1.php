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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/Scriptorium/remover.css" />
    <link rel="shortcut icon" href="/Scriptorium/imagens/favicon.png" type="image/x-icon" />
    <title>Scriptorium: Remover</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil"><img src="/Scriptorium/imagens/imguser.png" alt="Usuário" width="80%" /></div>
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
                    <img src="/Scriptorium/imagens/star.png" alt="Estrela" width="20" />
                    <h3><?php echo number_format($_SESSION['pontos_usuario'], 0, ',', '.'); ?></h3>
                </div>
            </div>
            <div class="tela">
                <div class="telasuperior">
                    <div><h2>Remover</h2></div>
                    <div><a href="paineladm.php"><h3 class="botaovoltar">Voltar</h3></a></div>
                </div>
                <div class="telaconteudo">
                    <div class="acoes">
                        <h2>ID para Remover</h2>
                         <form method="POST" action="processar_remover.php">
                            <input type="number" name="id_livro" required min="1" placeholder="Digite o ID do livro" />
                            <button type="submit" name="acao" value="remover" class="botaovoltar">Remover</button>
                        </form>
                    </div>
                    <div class="acoes">
                        <h2>ID para Suspender</h2>
                        <form method="POST" action="processar_remover.php">
                            <input type="number" name="id_livro" required min="1" placeholder="Digite o ID do livro" />
                            <button type="submit" name="acao" value="suspender" class="botaovoltar">Suspender</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
<script>
  function getQueryParam(param) {
    const params = new URLSearchParams(window.location.search);
    return params.get(param);
  }

  const msg = getQueryParam('msg');
  if (msg) {
    alert(decodeURIComponent(msg));
  }
</script>
</body>
</html>
