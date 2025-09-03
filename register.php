 <?php
session_start();
require 'db.php';

header('Content-Type: application/json');

$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (!$nome || !$email || !$senha) {
        $response['status'] = 'error';
        $response['message'] = 'Preencha todos os campos!';
        echo json_encode($response);
        exit;
    }

    // Verifica se o email já existe
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $response['status'] = 'error';
        $response['message'] = 'Este email já está cadastrado!';
        echo json_encode($response);
        exit;
    }

    // Criptografar a senha
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // Inserir usuário
    $stmt = $conn->prepare("INSERT INTO users (nome, email, senha) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $email, $senha_hash);

    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = 'Cadastro realizado com sucesso!';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Erro ao cadastrar usuário!';
    }

    $stmt->close();
    $conn->close();
} else {
    $response['status'] = 'error';
    $response['message'] = 'Método inválido!';
}

echo json_encode($response);
?>