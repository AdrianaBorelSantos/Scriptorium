<?php
// Conexão com o banco de dados
$servername = "localhost";
$username = "root"; // ajuste conforme seu ambiente
$password = "";     // ajuste conforme seu ambiente
$dbname = "bd_scriptorium";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Consulta limitando a 5 mensagens mais recentes
$sql = "SELECT * FROM suporte ORDER BY data_envio DESC LIMIT 5";
$result = $conn->query($sql);

// Verifica se há mensagens
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<div class='mensagem'>";
        echo "<strong>Usuário ID:</strong> " . $row["id_usuario"] . "<br>";
        echo "<strong>Email:</strong> " . htmlspecialchars($row["email"]) . "<br>";
        echo "<strong>Assunto:</strong> " . htmlspecialchars($row["assunto"]) . "<br>";
        echo "<small><em>Enviado em: " . $row["data_envio"] . "</em></small>";
       // echo "<hr>";
        echo "</div>";
    }
} else {
    echo "<p>Não há mensagens.</p>";
}

$conn->close();
?>
