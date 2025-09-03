 const loginForm = document.getElementById('loginForm');
const loginError = document.getElementById('loginError');

loginForm.addEventListener('submit', function(e) {
    e.preventDefault();

    const email = document.getElementById('emailLogin').value.trim();
    const senha = document.getElementById('senhaLogin').value.trim();

    loginError.textContent = ''; // limpa mensagem anterior

    if (email === '' || senha === '') {
        loginError.textContent = 'Por favor, preencha todos os campos!';
        return;
    }

    // envia para login.php
    fetch('login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `email=${encodeURIComponent(email)}&senha=${encodeURIComponent(senha)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.href = 'dashboard.php';
        } else {
            loginError.textContent = data.message; // mostra a mensagem de erro
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        loginError.textContent = 'Erro na conexão. Tente novamente.';
    });
});