 <?php
session_start();
require 'db.php';

header('Content-Type: application/json');

// Resposta padrão
$response = ['status' => 'error', 'message' => 'Ocorreu um erro inesperado.'];

// Usamos um bloco try...catch para capturar qualquer erro
try {
    // 1. VERIFICAÇÃO DE AUTENTICAÇÃO
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        http_response_code(401);
        throw new Exception('Usuário não autenticado.');
    }

    // 2. COLETA E VALIDAÇÃO DOS DADOS
    $action = $_POST['action'] ?? '';
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $texto = isset($_POST['texto']) ? trim($_POST['texto']) : null;

    // 3. ROTEAMENTO DE TODAS AS AÇÕES
    switch ($action) {
        case 'add':
            if (empty($texto)) {
                throw new Exception('O texto da tarefa não pode estar vazio.');
            }
            $stmt = $conn->prepare("INSERT INTO tasks (user_id, tarefa, status) VALUES (?, ?, 0)");
            if ($stmt === false) throw new Exception('Erro na query SQL (add): ' . $conn->error);
            
            $stmt->bind_param("is", $user_id, $texto);
            if ($stmt->execute()) {
                $response = ['status' => 'success', 'message' => 'Tarefa adicionada!'];
            } else {
                throw new Exception('Erro ao executar a inserção: ' . $stmt->error);
            }
            $stmt->close();
            break;

        case 'listar':
            $stmt = $conn->prepare("SELECT id, tarefa, status FROM tasks WHERE user_id = ? ORDER BY id DESC");
            if ($stmt === false) throw new Exception('Erro na query SQL (listar): ' . $conn->error);

            $stmt->bind_param("i", $user_id);
            if ($stmt->execute()) {
                $tarefas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $response = ['status' => 'success', 'tarefas' => $tarefas];
            } else {
                throw new Exception('Erro ao buscar as tarefas: ' . $stmt->error);
            }
            $stmt->close();
            break;
            
        case 'delete':
            if (!$id) throw new Exception('ID da tarefa inválido.');
            
            $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
            if ($stmt === false) throw new Exception('Erro na query SQL (delete): ' . $conn->error);

            $stmt->bind_param("ii", $id, $user_id);
            if ($stmt->execute()) {
                $response = ['status' => 'success', 'message' => 'Tarefa deletada!'];
            } else {
                throw new Exception('Erro ao deletar a tarefa: ' . $stmt->error);
            }
            $stmt->close();
            break;

        case 'toggle_status':
            if (!$id) throw new Exception('ID da tarefa inválido.');

            // Alterna o status entre 0 e 1 de forma inteligente
            $stmt = $conn->prepare("UPDATE tasks SET status = 1 - status WHERE id = ? AND user_id = ?");
            if ($stmt === false) throw new Exception('Erro na query SQL (toggle): ' . $conn->error);

            $stmt->bind_param("ii", $id, $user_id);
            if ($stmt->execute()) {
                $response = ['status' => 'success', 'message' => 'Status alterado!'];
            } else {
                throw new Exception('Erro ao alterar o status: ' . $stmt->error);
            }
            $stmt->close();
            break;
            
        case 'edit':
            if (!$id || empty($texto)) {
                throw new Exception('Dados inválidos para edição.');
            }
            
            $stmt = $conn->prepare("UPDATE tasks SET tarefa = ? WHERE id = ? AND user_id = ?");
            if ($stmt === false) throw new Exception('Erro na query SQL (edit): ' . $conn->error);

            $stmt->bind_param("sii", $texto, $id, $user_id);
            if ($stmt->execute()) {
                $response = ['status' => 'success', 'message' => 'Tarefa atualizada!'];
            } else {
                throw new Exception('Erro ao editar a tarefa: ' . $stmt->error);
            }
            $stmt->close();
            break;

        default:
            throw new Exception('Ação desconhecida ou inválida: ' . htmlspecialchars($action));
            break;
    }

} catch (Exception $e) {
    http_response_code(400); // Bad Request
    $response['message'] = $e->getMessage();
}

// 4. FINALIZAÇÃO
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
echo json_encode($response);
?