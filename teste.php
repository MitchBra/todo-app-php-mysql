 <?php
$host = "127.0.0.1";  // ou "localhost"
$port = 3307;         // porta correta do MariaDB
$user = "root";       // usuário padrão Wamp
$pass = "";           // senha padrão vazia
$dbname = "todo_app";

// criar conexão
$conn = new mysqli($host, $user, $pass, $dbname, $port);

// verificar erro
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

echo "Conexão feita com sucesso!";
?>