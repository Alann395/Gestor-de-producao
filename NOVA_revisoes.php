<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Revisões - MÚLTIPLAS TAREFAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .page-header {
            background: linear-gradient(135deg, #17a2b8 0%, #007bff 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .quick-add-card {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .search-result {
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background 0.2s;
        }
        .search-result:hover {
            background: #f0f0f0;
        }
        .search-results {
            max-height: 350px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            position: absolute;
            width: 100%;
            z-index: 1000;
            display: none;
        }
        .badge-cat {
            font-size: 0.75rem;
            padding: 4px 10px;
            margin-right: 5px;
        }
        .selected-item {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
            border-left: 5px solid #2196f3;
        }
        .task-item {
            background: white;
            border: 2px solid #28a745;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            position: relative;
        }
        .task-item .remove-task {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .task-counter {
            background: #ffc107;
            color: #000;
            font-weight: bold;
            padding: 5px 15px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container-fluid px-4 py-4">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="bi bi-lightning-fill"></i> Registro MÚLTIPLAS TAREFAS</h1>
                    <p class="mb-0">✅ Funcionário pode fazer VÁRIAS tarefas no mesmo período!</p>
                </div>
                <a href="index.php" class="btn btn-light btn-lg">
                    <i class="bi bi-house-door"></i> Voltar
                </a>
            </div>
        </div>

        <!-- FORMULÁRIO OTIMIZADO COM MÚLTIPLAS TAREFAS -->
        <div class="quick-add-card">
            <h4 class="mb-4"><i class="bi bi-plus-circle-fill"></i> Registrar Produção</h4>
            
            <!-- INFORMAÇÕES GERAIS (UMA VEZ) - ⭐ ATUALIZADO ⭐ -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-bold">📅 Data *</label>
                    <input type="date" class="form-control form-control-lg" id="dataGeral" required>
                    <small class="text-white">Formato: DD/MM/AAAA</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">👤 Funcionário *</label>
                    <select class="form-select form-select-lg" id="funcionarioGeral" required>
                        <option value="">Selecione...</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">⏰ Horas Trabalhadas *</label>
                    <input type="number" class="form-control form-control-lg" id="horasTrabalhadasGeral" 
                           step="0.25" min="0.25" max="24" placeholder="Ex: 8 ou 8.5" required>
                    <small class="text-white">Exemplos: 8 (8h), 8.5 (8h30), 4.25 (4h15)</small>
                </div>
            </div>

            <hr style="border-color: rgba(255,255,255,0.3); margin: 25px 0;">

            <!-- CONTADOR DE TAREFAS -->
            <div class="task-counter">
                📋 TAREFAS ADICIONADAS: <span id="taskCount">0</span>
            </div>

            <!-- LISTA DE TAREFAS -->
            <div id="tasksList"></div>

            <!-- ADICIONAR NOVA TAREFA -->
            <div class="card" style="background: rgba(255,255,255,0.2); border: 2px dashed white;">
                <div class="card-body">
                    <h5 class="text-white mb-3">➕ Adicionar Nova Tarefa</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-white">BUSCA RÁPIDA: Digite qualquer coisa</label>
                            <div style="position: relative;">
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="itemSearch" 
                                       placeholder="Ex: '001', 'fronha', 'bainha', 'elastico'..."
                                       autocomplete="off">
                                <div id="searchResults" class="search-results"></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-white">OU FILTRE: Categoria + Item</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <select class="form-select form-select-lg" id="categoryFilter" onchange="loadItemsByCategory()">
                                        <option value="">1º Categoria</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <select class="form-select form-select-lg" id="itemSelect" onchange="selectItemFromSelect()">
                                        <option value="">2º Item</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <input type="hidden" id="selectedSubitemId">
                            <input type="hidden" id="selectedMetaPorHora">
                            <div id="selectedItemDisplay" class="selected-item" style="display:none;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>✅ Item Selecionado:</strong><br>
                                        <span class="badge badge-cat bg-primary" id="selectedCat"></span>
                                        <span id="selectedDesc"></span>
                                        <br>
                                        <small class="text-muted">Meta/Hora: <strong id="selectedMeta">0</strong> unidades</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-white">📦 Quantidade *</label>
                            <input type="number" class="form-control form-control-lg" 
                                   id="quantidadeTarefa" placeholder="Ex: 500" min="1">
                        </div>

                        <div class="col-md-12">
                            <button type="button" class="btn btn-warning btn-lg w-100 fw-bold" onclick="adicionarTarefa()">
                                <i class="bi bi-plus-circle"></i> ADICIONAR ESTA TAREFA À LISTA
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOTÃO FINAL -->
            <div class="mt-4">
                <button type="button" class="btn btn-light btn-lg w-100 fw-bold" onclick="salvarTodasTarefas()" id="btnSalvarTudo">
                    <i class="bi bi-check-circle"></i> REGISTRAR TODAS AS TAREFAS
                </button>
            </div>
        </div>

        <!-- Filtros -->
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-funnel"></i> Filtrar Registros</h6>
                <div class="row g-3 align-items-end">
                    <div class="col-md-2">
                        <label class="form-label">Data Início</label>
                        <input type="date" class="form-control" id="dataInicio">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Data Fim</label>
                        <input type="date" class="form-control" id="dataFim">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Funcionário</label>
                        <select class="form-select" id="funcionarioFiltro">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Categoria</label>
                        <select class="form-select" id="categoriaFiltro">
                            <option value="">Todas</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100" onclick="loadRevisoes()">
                            <i class="bi bi-search"></i> Buscar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista - ⭐ ATUALIZADO ⭐ -->
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between">
                <h5 class="mb-0"><i class="bi bi-list-check"></i> Registros</h5>
                <span class="badge bg-info fs-6" id="totalRevisoes">0</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Data</th>
                                <th>Funcionário</th>
                                <th>Cat</th>
                                <th>Item</th>
                                <th class="text-center">Qtd</th>
                                <th class="text-center">Horas</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="tabelaRevisoes">
                            <tr><td colspan="7" class="text-center py-4 text-muted">Carregando...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edição - ⭐ ATUALIZADO ⭐ -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Editar Registro</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="editId">
                        <div class="mb-3">
                            <label>Funcionário</label>
                            <select class="form-select" id="editFuncionario"></select>
                        </div>
                        <div class="mb-3">
                            <label>Quantidade</label>
                            <input type="number" class="form-control" id="editQuantidade">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Data</label>
                                <input type="date" class="form-control" id="editData">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Horas Trabalhadas</label>
                                <input type="number" class="form-control" id="editHorasTrabalhadas" 
                                       step="0.25" min="0.25" max="24" placeholder="Ex: 8 ou 8.5">
                                <small class="text-muted">Exemplos: 8 (8h), 8.5 (8h30), 4.25 (4h15)</small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="salvarEdicao()">Salvar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Exclusão -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirmar Exclusão</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir este registro?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" onclick="confirmarExclusao()">Excluir</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let allSubitens = [];
        let allCategorias = [];
        let allFuncionarios = [];
        let tarefas = [];
        let deleteId = null;

        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

        // ⭐ INICIALIZAÇÃO - Definir data de hoje no formato YYYY-MM-DD (padrão HTML5)
        document.addEventListener('DOMContentLoaded', () => {
            const hoje = new Date().toISOString().split('T')[0];
            document.getElementById('dataGeral').value = hoje;
            document.getElementById('dataInicio').value = hoje;
            document.getElementById('dataFim').value = hoje;
            
            loadAllData().then(loadRevisoes);
        });

        async function loadAllData() {
            await Promise.all([
                loadFuncionarios(),
                loadCategorias(),
                loadAllSubitens()
            ]);
        }

        async function loadFuncionarios() {
            const response = await fetch('api.php?action=getFuncionarios');
            const data = await response.json();
            if (data.success && data.data) {
                allFuncionarios = data.data;
                
                ['funcionarioGeral', 'funcionarioFiltro', 'editFuncionario'].forEach(selectId => {
                    const select = document.getElementById(selectId);
                    if (select) {
                        const isGeral = selectId === 'funcionarioGeral';
                        select.innerHTML = isGeral 
                            ? '<option value="">Selecione...</option>' 
                            : '<option value="">Todos</option>';
                        allFuncionarios.forEach(f => {
                            select.add(new Option(f.nome, f.id));
                        });
                    }
                });
            }
        }

        async function loadCategorias() {
            const response = await fetch('api.php?action=getCategorias');
            const data = await response.json();
            if (data.success && data.data) {
                allCategorias = data.data;
                
                ['categoryFilter', 'categoriaFiltro'].forEach(selectId => {
                    const select = document.getElementById(selectId);
                    if (select) {
                        const isFilter = selectId === 'categoryFilter';
                        select.innerHTML = isFilter 
                            ? '<option value="">1º Categoria</option>' 
                            : '<option value="">Todas</option>';
                        allCategorias.forEach(cat => {
                            select.add(new Option(`${cat.codigo} - ${cat.nome}`, cat.id));
                        });
                    }
                });
            }
        }

        async function loadAllSubitens() {
            const response = await fetch('api.php?action=getSubitens');
            const data = await response.json();
            if (data.success && data.data) {
                allSubitens = data.data;
            }
        }

        async function loadItemsByCategory() {
            const catId = document.getElementById('categoryFilter').value;
            const itemSelect = document.getElementById('itemSelect');
            itemSelect.innerHTML = '<option value="">2º Item</option>';
            
            if (catId) {
                const itens = allSubitens.filter(s => s.categoria_id == catId);
                itens.forEach(item => {
                    itemSelect.add(new Option(item.descricao, item.id));
                });
            }
        }

        function selectItemFromSelect() {
            const itemId = document.getElementById('itemSelect').value;
            if (itemId) {
                const item = allSubitens.find(s => s.id == itemId);
                if (item) selectItem(item);
            }
        }

        // Busca rápida
        document.getElementById('itemSearch').addEventListener('input', function(e) {
            const termo = e.target.value.toLowerCase();
            const resultDiv = document.getElementById('searchResults');
            
            if (termo.length < 2) {
                resultDiv.style.display = 'none';
                return;
            }
            
            const results = allSubitens.filter(item => {
                return item.categoria_codigo.toLowerCase().includes(termo) ||
                       item.categoria_nome.toLowerCase().includes(termo) ||
                       item.descricao.toLowerCase().includes(termo);
            });
            
            if (results.length > 0) {
                resultDiv.innerHTML = results.map(item => `
                    <div class="search-result" onclick='selectItem(${JSON.stringify(item).replace(/'/g, "&#39;")})'>
                        <span class="badge badge-cat bg-primary">${item.categoria_codigo}</span>
                        ${item.descricao}
                        <br><small class="text-muted">Meta/Hora: ${item.meta_por_hora}</small>
                    </div>
                `).join('');
                resultDiv.style.display = 'block';
            } else {
                resultDiv.innerHTML = '<div class="search-result text-muted">Nenhum resultado</div>';
                resultDiv.style.display = 'block';
            }
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('#itemSearch') && !e.target.closest('#searchResults')) {
                document.getElementById('searchResults').style.display = 'none';
            }
        });

        function selectItem(item) {
            document.getElementById('selectedSubitemId').value = item.id;
            document.getElementById('selectedMetaPorHora').value = item.meta_por_hora;
            document.getElementById('selectedCat').textContent = item.categoria_codigo;
            document.getElementById('selectedDesc').textContent = item.descricao;
            document.getElementById('selectedMeta').textContent = item.meta_por_hora;
            document.getElementById('selectedItemDisplay').style.display = 'block';
            document.getElementById('searchResults').style.display = 'none';
            document.getElementById('itemSearch').value = '';
            document.getElementById('quantidadeTarefa').focus();
        }

        function adicionarTarefa() {
            const subitemId = document.getElementById('selectedSubitemId').value;
            const quantidade = document.getElementById('quantidadeTarefa').value;
            
            if (!subitemId) {
                alert('❌ Selecione um item primeiro!');
                return;
            }
            if (!quantidade || quantidade <= 0) {
                alert('❌ Informe uma quantidade válida!');
                return;
            }
            
            const item = allSubitens.find(s => s.id == subitemId);
            tarefas.push({
                subitem_id: subitemId,
                quantidade: parseInt(quantidade),
                categoria_codigo: item.categoria_codigo,
                descricao: item.descricao,
                meta_por_hora: item.meta_por_hora
            });
            
            atualizarListaTarefas();
            
            // Limpar seleção
            document.getElementById('selectedItemDisplay').style.display = 'none';
            document.getElementById('quantidadeTarefa').value = '';
            document.getElementById('selectedSubitemId').value = '';
        }

        function atualizarListaTarefas() {
            document.getElementById('taskCount').textContent = tarefas.length;
            const lista = document.getElementById('tasksList');
            
            if (tarefas.length === 0) {
                lista.innerHTML = '';
                return;
            }
            
            lista.innerHTML = tarefas.map((tarefa, index) => `
                <div class="task-item">
                    <button class="btn btn-sm btn-danger remove-task" onclick="removerTarefa(${index})">
                        <i class="bi bi-x"></i>
                    </button>
                    <strong>#${index + 1}</strong> 
                    <span class="badge bg-primary">${tarefa.categoria_codigo}</span>
                    ${tarefa.descricao}
                    <br>
                    <small class="text-muted">
                        Quantidade: <strong>${formatNumber(tarefa.quantidade)}</strong> | 
                        Meta/Hora: ${tarefa.meta_por_hora}
                    </small>
                </div>
            `).join('');
        }

        function removerTarefa(index) {
            tarefas.splice(index, 1);
            atualizarListaTarefas();
        }

        // ⭐ SALVAR COM NOVO FORMATO (horas_trabalhadas)
        async function salvarTodasTarefas() {
            if (tarefas.length === 0) {
                alert('❌ Adicione pelo menos uma tarefa!');
                return;
            }
            
            const data = document.getElementById('dataGeral').value;
            const funcionarioId = document.getElementById('funcionarioGeral').value;
            const horasTrabalhadas = parseFloat(document.getElementById('horasTrabalhadasGeral').value);
            
            if (!data || !funcionarioId || !horasTrabalhadas) {
                alert('❌ Preencha Data, Funcionário e Horas Trabalhadas!');
                return;
            }
            
            if (horasTrabalhadas <= 0 || horasTrabalhadas > 24) {
                alert('❌ Horas trabalhadas deve ser entre 0.25 e 24!');
                return;
            }
            
            const horaRegistro = new Date().toLocaleTimeString('pt-BR', {
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: false
            });
            
            let sucesso = 0;
            let erros = 0;
            
            for (const tarefa of tarefas) {
                const formData = new FormData();
                formData.append('action', 'addRevisao');
                formData.append('subitem_id', tarefa.subitem_id);
                formData.append('funcionario_id', funcionarioId);
                formData.append('quantidade', tarefa.quantidade);
                formData.append('data_entrega', data);
                formData.append('horas_trabalhadas', horasTrabalhadas);
                formData.append('hora_registro', horaRegistro);
                
                try {
                    const response = await fetch('api.php', { method: 'POST', body: formData });
                    const result = await response.json();
                    
                    if (result.success) {
                        sucesso++;
                    } else {
                        erros++;
                        console.error('Erro ao salvar tarefa:', result.message);
                    }
                } catch (error) {
                    erros++;
                    console.error('Erro na requisição:', error);
                }
            }
            
            if (sucesso > 0) {
                alert(`✅ ${sucesso} tarefa(s) registrada(s) com sucesso!${erros > 0 ? `\n❌ ${erros} erro(s)` : ''}`);
                
                tarefas = [];
                atualizarListaTarefas();
                document.getElementById('dataGeral').value = new Date().toISOString().split('T')[0];
                document.getElementById('funcionarioGeral').value = '';
                document.getElementById('horasTrabalhadasGeral').value = '';
                
                loadRevisoes();
            } else {
                alert('❌ Erro ao salvar as tarefas!');
            }
        }

        // ⭐ CARREGAR REVISÕES COM NOVO FORMATO
        async function loadRevisoes() {
            const params = new URLSearchParams({
                action: 'getRevisoes',
                data_inicio: document.getElementById('dataInicio').value,
                data_fim: document.getElementById('dataFim').value
            });
            
            const catId = document.getElementById('categoriaFiltro').value;
            const funcId = document.getElementById('funcionarioFiltro').value;
            if (catId) params.append('categoria_id', catId);
            if (funcId) params.append('funcionario_id', funcId);
            
            const response = await fetch(`api.php?${params}`);
            const data = await response.json();
            
            const tbody = document.getElementById('tabelaRevisoes');
            tbody.innerHTML = '';
            
            if (data.success && data.data && data.data.length > 0) {
                document.getElementById('totalRevisoes').textContent = data.data.length + ' registros';
                
                data.data.forEach(r => {
                    const horas = r.horas_trabalhadas ? parseFloat(r.horas_trabalhadas).toFixed(2) + 'h' : '-';
                    
                    tbody.innerHTML += `
                        <tr>
                            <td>${formatDateBR(r.data_entrega)}</td>
                            <td><span class="badge bg-success">${r.funcionario_nome || 'N/A'}</span></td>
                            <td><span class="badge bg-primary">${r.categoria_codigo}</span></td>
                            <td><small>${r.subitem_descricao}</small></td>
                            <td class="text-center"><strong>${formatNumber(r.quantidade)}</strong></td>
                            <td class="text-center"><strong>${horas}</strong></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning" onclick='editarRevisao(${JSON.stringify(r).replace(/'/g, "&apos;")})'>
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="excluirRevisao(${r.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            } else {
                document.getElementById('totalRevisoes').textContent = '0 registros';
                tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Nenhum registro</td></tr>';
            }
        }

        // ⭐ EDITAR COM NOVO FORMATO
        function editarRevisao(r) {
            document.getElementById('editId').value = r.id;
            document.getElementById('editFuncionario').value = r.funcionario_id || '';
            document.getElementById('editQuantidade').value = r.quantidade;
            document.getElementById('editData').value = r.data_entrega;
            document.getElementById('editHorasTrabalhadas').value = r.horas_trabalhadas || '';
            editModal.show();
        }

        // ⭐ SALVAR EDIÇÃO COM NOVO FORMATO
        async function salvarEdicao() {
            const formData = new FormData();
            formData.append('action', 'updateRevisao');
            formData.append('id', document.getElementById('editId').value);
            formData.append('funcionario_id', document.getElementById('editFuncionario').value);
            formData.append('quantidade', document.getElementById('editQuantidade').value);
            formData.append('data_entrega', document.getElementById('editData').value);
            formData.append('horas_trabalhadas', document.getElementById('editHorasTrabalhadas').value);
            formData.append('hora_registro', new Date().toLocaleTimeString('pt-BR', {
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: false
            }));
            formData.append('observacao', '');
            
            const response = await fetch('api.php', { method: 'POST', body: formData });
            const data = await response.json();
            
            if (data.success) {
                alert('✅ ' + data.message);
                editModal.hide();
                loadRevisoes();
            } else {
                alert('❌ Erro: ' + data.message);
            }
        }

        function excluirRevisao(id) {
            deleteId = id;
            deleteModal.show();
        }

        async function confirmarExclusao() {
            const formData = new FormData();
            formData.append('action', 'deleteRevisao');
            formData.append('id', deleteId);
            
            const response = await fetch('api.php', { method: 'POST', body: formData });
            const data = await response.json();
            
            if (data.success) {
                alert('✅ ' + data.message);
                loadRevisoes();
            } else {
                alert('❌ Erro: ' + data.message);
            }
            
            deleteModal.hide();
            deleteId = null;
        }

        // ⭐ FUNÇÕES DE FORMATAÇÃO ATUALIZADAS
        function formatNumber(n) { 
            return new Intl.NumberFormat('pt-BR').format(n); 
        }
        
        function formatDateBR(d) { 
            if (!d) return '-';
            const [ano, mes, dia] = d.split('-');
            return `${dia}/${mes}/${ano}`;
        }
    </script>
</body>
</html>