 <?php
// 1. Iniciar a sessão é sempre a primeira coisa a ser feita.
session_start();

// 2. VERIFICAÇÃO DE SEGURANÇA: O usuário está logado?
// Em uma aplicação real, a página de login criaria a variável $_SESSION['user_id'].
// Se essa variável não existir, significa que o usuário não fez login.
if (!isset($_SESSION['user_id'])) {
    // Redireciona o usuário para a página de login.
    header('Location: login.php');
    // Garante que o restante do código não seja executado após o redirecionamento.
    exit;
}

// Se o código chegou até aqui, o usuário está autenticado e pode ver a página.
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ToDo App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="dashboard-header">
        <h1>Olá, <?php echo htmlspecialchars($_SESSION['user_nome']); ?>!</h1>
        
        <a href="logout.php" class="logout-button">Sair</a>
    </header>

    <main>
        <form id="add-tarefa-form">
            <input type="text" id="nova-tarefa" placeholder="Adicionar nova tarefa..." required>
            <button type="submit">Adicionar</button>
            <div id="mensagemTarefa"></div>
        </form>

        <ul id="lista-tarefas">
            </ul>
    </main>

    <script src="dashboard.js"></script>
</body>
</html