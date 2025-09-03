 const cadastroForm = document.getElementById('cadastroForm');
const cadastroError = document.getElementById('cadastroError');
const cadastroSuccess = document.getElementById('cadastroSuccess');

cadastroForm.addEventListener('submit', function(e) {
    e.preventDefault(); // impede envio padrão do form

    cadastroError.textContent = '';
    cadastroSuccess.textContent = '';

    const nome = document.getElementById('nome').value.trim();
    const email = document.getElementById('emailCadastro').value.trim();
    const senha = document.getElementById('senhaCadastro').value.trim();
    const confirmar = document.getElementById('confirmarSenha').value.trim();

    if (senha !== confirmar) {
        cadastroError.textContent = 'As senhas não coincidem!';
        return;
    }

    if (!nome || !email || !senha) {
        cadastroError.textContent = 'Preencha todos os campos!';
        return;
    }

    fetch('register.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `nome=${encodeURIComponent(nome)}&email=${encodeURIComponent(email)}&senha=${encodeURIComponent(senha)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            cadastroSuccess.textContent = data.message;
            cadastroForm.reset();
        } else {
            cadastroError.textContent = data.message;
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        cadastroError.textContent = 'Erro na conexão. Tente novamente.';
    });
});