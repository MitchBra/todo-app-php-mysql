 <?php
session_start();
require 'db.php';

header('Content-Type: application/json'); // importante: avisa que é JSON

$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $conn->prepare("SELECT id, nome, senha FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['user_nome'] = $usuario['nome'];

            $response['status'] = 'success';
            $response['message'] = 'Login realizado com sucesso!';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Senha incorreta!';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Usuário não encontrado!';
    }

    $stmt->close();
    $conn->close();
} else {
    $response['status'] = 'error';
    $response['message'] = 'Método inválido!';
}

// Retorna o JSON para o JavaScript
echo json_encode($response);