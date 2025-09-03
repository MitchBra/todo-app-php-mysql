 document.addEventListener('DOMContentLoaded', () => {
    // --- 1. Seleção dos Elementos do DOM ---
    const form = document.getElementById('add-tarefa-form');
    const input = document.getElementById('nova-tarefa');
    const lista = document.getElementById('lista-tarefas');
    const mensagem = document.getElementById('mensagemTarefa');

    // --- 2. Função para Renderizar a Lista de Tarefas (ATUALIZADA) ---
    function renderizarTarefas(tarefas) {
        lista.innerHTML = ''; // Limpa a lista atual

        if (tarefas.length === 0) {
            lista.innerHTML = '<li class="nenhuma-tarefa">Você ainda não tem tarefas. Adicione uma!</li>';
            return;
        }

        tarefas.forEach(t => {
            const li = document.createElement('li');
            li.dataset.id = t.id;
            if (t.status == 1) {
                li.classList.add('concluida');
            }

            // A estrutura HTML agora inclui o formulário de edição, que fica escondido
            li.innerHTML = `
                <span>${t.tarefa}</span>
                
                <div class="form-edicao">
                    <input type="text" value="${t.tarefa}">
                    <button class="salvar">Salvar</button>
                    <button class="cancelar">Cancelar</button>
                </div>

                <div class="botoes-acao">
                    <button class="editar" title="Editar Tarefa">Editar</button>
                    <button class="deletar" title="Deletar Tarefa">Deletar</button>
                    <button class="concluir" title="Concluir/Desmarcar Tarefa">${t.status == 1 ? 'Desmarcar' : 'Concluir'}</button>
                </div>
            `;

            lista.appendChild(li);
        });
    }

    // --- 3. Função para Carregar as Tarefas do Servidor ---
    async function carregarTarefas() {
        try {
            const response = await fetch('tarefa_action.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: new URLSearchParams({ action: 'listar' })
            });

            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }

            const data = await response.json();

            if (data.status === 'success') {
                renderizarTarefas(data.tarefas);
            } else {
                throw new Error(data.message);
            }
        } catch (error) {
            console.error('Falha ao carregar tarefas:', error);
            lista.innerHTML = `<li class="erro">Não foi possível carregar as tarefas. Tente novamente mais tarde.</li>`;
        }
    }

    // --- 4. Função Genérica para Executar Ações ---
    async function executarAcaoTarefa(formData) {
        try {
            const response = await fetch('tarefa_action.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Ocorreu um erro desconhecido.');
            }

            mensagem.textContent = data.message;
            mensagem.style.color = 'green';
            
            // Apenas recarrega a lista se a ação não for de deleção (para manter a animação suave)
            if (formData.get('action') !== 'delete') {
                carregarTarefas();
            }
            
            setTimeout(() => { mensagem.textContent = ''; }, 3000);

        } catch (error) {
            console.error('Erro ao executar ação:', error);
            mensagem.textContent = error.message;
            mensagem.style.color = 'red';
            // Se uma ação falhar, recarrega a lista para reverter qualquer mudança visual otimista
            carregarTarefas();
        }
    }

    // --- 5. Adicionando os Event Listeners ---

    // Evento para adicionar uma nova tarefa
    form.addEventListener('submit', e => {
        e.preventDefault();
        const texto = input.value.trim();
        if (texto) {
            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('texto', texto);
            executarAcaoTarefa(formData);
            form.reset();
        }
    });

    // Delegação de Eventos para a lista (ATUALIZADA)
    lista.addEventListener('click', e => {
        const botao = e.target;
        const li = botao.closest('li');
        if (!li) return;

        const id = li.dataset.id;
        const formData = new FormData();
        formData.append('id', id);

        // --- Ação de DELETAR (sem confirmação) ---
        if (botao.classList.contains('deletar')) {
            li.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
            li.style.transform = 'scale(0.9)';
            li.style.opacity = '0';

            setTimeout(() => {
                formData.append('action', 'delete');
                executarAcaoTarefa(formData);
                // A remoção visual completa acontece quando carregarTarefas é chamado após o sucesso
            }, 300);
        }
        
        // --- Ação de CONCLUIR ---
        else if (botao.classList.contains('concluir')) {
            li.classList.toggle('concluida');
            formData.append('action', 'toggle_status');
            executarAcaoTarefa(formData);
        }
        
        // --- Entrar no MODO DE EDIÇÃO ---
        else if (botao.classList.contains('editar')) {
            li.classList.add('editing');
            li.querySelector('.form-edicao input').focus();
        }

        // --- Ação de CANCELAR a edição ---
        else if (botao.classList.contains('cancelar')) {
            li.classList.remove('editing');
        }

        // --- Ação de SALVAR a edição ---
        else if (botao.classList.contains('salvar')) {
            const novoTexto = li.querySelector('.form-edicao input').value.trim();
            const textoAtual = li.querySelector('span').textContent;

            if (novoTexto && novoTexto !== textoAtual) {
                formData.append('action', 'edit');
                formData.append('texto', novoTexto);
                executarAcaoTarefa(formData);
            } else {
                li.classList.remove('editing');
            }
        }
    });

    // --- 6. Carga Inicial ---
    carregarTarefas();
})