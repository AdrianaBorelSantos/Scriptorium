<?php
// Conexão com o banco de dados
$servername = "localhost"; // ou o IP do seu servidor MySQL
$username = "root"; // usuário do banco de dados
$password = ""; // senha do banco de dados
$dbname = "bd_scriptorium"; // nome do banco de dados

// Criando a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificando a conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Consulta para pegar os3 últimos eventos
$sql = "SELECT * FROM eventos ORDER BY id_evento DESC LIMIT 5";
$result = $conn->query($sql);

// Verificando se existem eventos
if ($result->num_rows > 0) {
    // Iniciando a exibição dos eventos
    while($row = $result->fetch_assoc()) {
        echo "<div class='evento'>";
        echo "<span>ID" . $row['id_evento'] . "</span>";
        echo "<span>Evento:" . $row['relatorio'] . "</span>";
        echo "</div>";

    }
} else {
    echo "<p>Nenhum evento encontrado.</p>";
}

// Fechando a conexão com o banco de dados
$conn->close();
?>
