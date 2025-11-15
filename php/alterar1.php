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
    <link rel="stylesheet" href="/Scriptorium/alterar.css">
    <link rel="shortcut icon" href="/Sciptorium/imagens/favicon.png" type="image/x-icon">
    <title>Scriptorium: Alterar</title>
</head>
<body>
    <main>
        <div class="colunaesquerda">
            <div class="boxperfil"><img src="/Scriptorium/imagens/imguser.png" alt="" width="80%"></div>
            <div class="caixabotoes">
            <div class="colunaesquerdap"><p>.</p></div> 
                <a href="paineladm.php"><div class="botaoselect">
                    <h3>Painel</h3>
                </div></a>
                <a href="buscalivroadm1php"><div class="botao">
                    <h3>Livros</h3>
                </div></a>
                <a href="usuariosadm1.php"><div class="botao">
                    <h3>Usuários</h3>
                </div></a>
                <a href="rankingadm1.php"><div class="botao">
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
            <div class="tela">
                <div class="telasuperior">
                    <div><h2>Alterar</h2></div>
                    <div><a href="paineladm.php"><h3 class="botaovoltar">Voltar</h3></a></div>
                </div>
                <div class="telaconteudo">
                    <div class="boxalinhamento">
                        <div class="box2">
                        <label for="" class="labelcss2">ID</label>
                        <input type="number" class="tituloinput">
                        </div>
                        <div class="box1">
                        <label for="" class="labelcss">Título</label>
                        <input type="text" class="tituloinput">
                        </div>
                        <div class="box1">
                        <label for="" class="labelcss">Gênero</label>
                        <input type="text" id="" name="">
                        </div>
                    </div>
                    <div class="box1">
                        <label for="" class="labelcss">Autor</label>
                        <input type="text" class="autorinput">
                    </div>
                    <div class="boxalinhamento">
                        <div class="box1">
                        <label for="" class="labelcss">Páginas</label>
                        <input type="number">
                        </div>
                        <div class="box1">
                        <label for="" class="labelcss">Idade Min.</label>
                        <input type="number">
                        </div>
                        <div class="box1">
                        <label for="" class="labelcss">Capa</label>
                        <input type="text">
                        </div>
                        <div class="box1">
                        <label for="" class="labelcss">ISBN</label>
                        <input type="text">
                        </div>
                    </div>
                    <div class="boxalinhamento">
                        <div class="box1">
                        <label for="" class="labelcsstxt">Observações</label>
                        <textarea name="" id=""></textarea>
                        </div>
                        <button><h3>Salvar</h3></button>
                    </div>
                </div>
            </div>
        </div>
    </main>
<script>
document.querySelector('.tituloinput').addEventListener('change', function() {
    const id = this.value;
    if (!id) return;

    fetch(`get_livro.php?id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.erro) {
                alert(data.erro);
                return;
            }

            document.querySelectorAll('input')[1].value = data.titulo_livro;
            document.querySelectorAll('input')[2].value = data.genero || '';
            document.querySelectorAll('input')[3].value = data.autor_livro;
            document.querySelectorAll('input')[4].value = data.paginas_livro;
            document.querySelectorAll('input')[5].value = data.idade_minima;
            document.querySelectorAll('input')[6].value = data.capa_livro;
            document.querySelectorAll('input')[7].value = data.isbn_livro;
            document.querySelector('textarea').value = data.observacao || '';
        });
});

// Atualizar livro
document.querySelector('button').addEventListener('click', function() {
    const inputs = document.querySelectorAll('input');
    const data = {
        id_livro: inputs[0].value,
        titulo_livro: inputs[1].value,
        genero: inputs[2].value, // Não está na tabela atualmente
        autor_livro: inputs[3].value,
        paginas_livro: inputs[4].value,
        idade_minima: inputs[5].value,
        capa_livro: inputs[6].value,
        isbn_livro: inputs[7].value,
        observacao: document.querySelector('textarea').value
    };

    fetch('update_livro.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(res => {
        if (res.sucesso) {
            alert("Livro atualizado com sucesso!");
        } else {
            alert("Erro ao atualizar livro.");
        }
    });
});
</script>
</body>
</html>