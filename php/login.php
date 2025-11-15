<?php
// Iniciando a sessão
session_start();

// Conexão com o banco de dados
$host = '127.0.0.1';
$username = 'root';  // Usuário padrão do XAMPP
$password = '';      // Senha padrão do XAMPP
$dbname = 'bd_scriptorium';

// Criando a conexão
$conn = new mysqli($host, $username, $password, $dbname);

// Verificando se a conexão foi bem-sucedida
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Pegando os dados do formulário de login
$email = $_POST['email'];
$senha = $_POST['senha'];

// Consultando o banco de dados para verificar o e-mail
$sql = "SELECT * FROM usuarios WHERE email_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Verificando se o usuário existe
if ($result->num_rows > 0) {
    // Usuário encontrado, verificando a senha
    $row = $result->fetch_assoc();

    // Comparando as senhas em texto simples
    if ($senha == $row['senha_usuario']) {
        // Senha correta, criando as variáveis de sessão
        $_SESSION['id_usuario'] = $row['id_usuario'];
        $_SESSION['nome_usuario'] = $row['nome_usuario'];
        $_SESSION['nivel_usuario'] = $row['nivel_usuario'];
        $_SESSION['pontos_usuario'] = $row['pontos_usuario']; // ← ADICIONAR ESTA LINHA

        // Redirecionando conforme o nível de acesso do usuário
        if ($row['nivel_usuario'] == 1) {
            header("Location:painelusuario.php");
        } else if ($row['nivel_usuario'] == 2) {
            header("Location:paineladm.php");
        }
        exit();
    } else {
        // Senha incorreta
        header("Location: /Scriptorium/index.html?msg=" . urlencode("Senha incorreta!"));
        exit();
    }
} else {
    // E-mail não encontrado
    header("Location: /Scriptorium/index.html?msg=" . urlencode("E-mail não cadastrado!"));
    exit();
}

$conn->close();
?>




