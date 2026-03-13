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
            color: #000;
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

        
        
        /* 🔥 INPUT DE HORAS NO FORMATO HH:MM - SUPER FÁCIL! */
        .hour-input-simple {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }
        .time-input-large {
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            padding: 15px;
            border: 3px solid #28a745;
            border-radius: 15px;
        }
        .hour-value-display {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-top: 15px;
        }
        .hour-value-display .big-number {
            font-size: 3rem;
            font-weight: bold;
            margin: 10px 0;
        }

        /* 🔥 CARD DE DESEMPENHO EM TEMPO REAL */
        .desempenho-preview {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            border-radius: 15px;
            padding: 20px 25px;
            margin-top: 20px;
            border: 2px solid rgba(255,255,255,0.15);
            animation: fadeIn 0.4s ease;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
        .desempenho-preview .perc-value {
            font-size: 3.2rem;
            font-weight: 900;
            line-height: 1;
        }
        .desempenho-preview .perc-label {
            font-size: 0.8rem;
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .desempenho-barra-container {
            height: 10px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            overflow: hidden;
            margin: 10px 0 4px;
        }
        .desempenho-barra {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease, background 0.5s ease;
        }
        .task-item-meta {
            font-size: 0.78rem;
            color: #666;
            margin-top: 3px;
        }
        .badge-efic-tarefa {
            font-size: 0.75rem;
        }
        /* Coluna % eficiência na tabela */
        .badge-efic {
            min-width: 58px;
            display: inline-block;
            text-align: center;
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
            
            <!-- INFORMAÇÕES GERAIS -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold">📅 Data *</label>
                    <input type="text" class="form-control form-control-lg" id="dataGeral" 
                           placeholder="DD/MM/AAAA" maxlength="10" required
                           oninput="formatarDataBR(this)">
                    <small class="text-white">Formato: DD/MM/AAAA</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">👤 Funcionário *</label>
                    <select class="form-select form-select-lg" id="funcionarioGeral" required>
                        <option value="">Selecione...</option>
                    </select>
                </div>
            </div>

            <!-- 🔥 INPUT DE HORAS NO FORMATO HH:MM - SUPER INTUITIVO! -->
            <div class="hour-input-simple">
                <label class="form-label fw-bold text-dark mb-3">
                    <i class="bi bi-clock-fill text-primary"></i> Quantas horas trabalhou hoje? *
                </label>
                
                <div class="row align-items-center">
                    <div class="col-md-8">
                <input type="text" 
       class="form-control time-input-large" 
       id="horasTrabalhadasInput" 
       placeholder="00:00"
       maxlength="5"
       required
       oninput="formatTimeInput(this); updateHourDisplay()"
       onblur="completarZeros(this)"
       pattern="[0-9]{1,2}:[0-9]{2}"
       title="Digite no formato HH:MM (ex: 7:30 ou 08:30)">
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-lightbulb"></i> Digite no formato HH:MM (ex: 08:30 ou 20:45)
                        </small>
                    </div>
<div class="col-md-4">
    <div class="hour-value-display">
        <div class="small">Total Trabalhado</div>
        <div class="big-number" id="hourDisplay">00:00</div>
        <div class="small" id="hourDisplayDecimal" style="display: none; margin-top: 5px;"></div>
    </div>
</div>
                </div>
            </div>

            <hr style="border-color: rgba(255,255,255,0.3); margin: 25px 0;">

            <!-- CONTADOR DE TAREFAS -->
            <div class="task-counter">
                📋 TAREFAS ADICIONADAS: <span id="taskCount">0</span>
            </div>

            <!-- LISTA DE TAREFAS -->
            <div id="tasksList"></div>

            <!-- 🔥 PREVIEW DE DESEMPENHO EM TEMPO REAL -->
            <div id="desempenhoPreview" style="display:none;"></div>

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

        <!-- FILTROS -->
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-funnel"></i> Filtrar Revisões</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Data Início</label>
                        <input type="text" class="form-control" id="dataInicio" 
                               placeholder="DD/MM/AAAA" maxlength="10"
                               oninput="formatarDataBR(this)">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Data Fim</label>
                        <input type="text" class="form-control" id="dataFim" 
                               placeholder="DD/MM/AAAA" maxlength="10"
                               oninput="formatarDataBR(this)">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Categoria</label>
                        <select class="form-select" id="categoriaFiltro">
                            <option value="">Todas</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Funcionário</label>
                        <select class="form-select" id="funcionarioFiltro">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button class="btn btn-primary w-100" onclick="loadRevisoes()">
                            <i class="bi bi-search"></i> Buscar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABELA DE REVISÕES -->
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Revisões Cadastradas</h5>
                <span class="badge bg-light text-dark" id="totalRevisoes">0 registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Funcionário</th>
                                <th>Cat</th>
                                <th>Item</th>
                                <th class="text-center">Qtd</th>
                                <th class="text-center">Horas Trab.</th>
                                <th class="text-center">Desempenho</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="tabelaRevisoes">
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bi bi-hourglass-split fs-3"></i>
                                    <p class="mt-2">Carregando...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Edição -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Editar Revisão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editId">
                    
                    <div class="mb-3">
                        <label class="form-label">Funcionário</label>
                        <select class="form-select" id="editFuncionario">
                            <option value="">Selecione...</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantidade</label>
                        <input type="number" class="form-control" id="editQuantidade" min="1">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Data</label>
                        <input type="date" class="form-control" id="editData">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Horas Trabalhadas (HH:MM)</label>
                        <input type="text" 
                               class="form-control form-control-lg text-center" 
                               id="editHorasTrabalhadas"
                               placeholder="00:00"
                               maxlength="5"
                               oninput="formatTimeInput(this)">
                        <small class="text-muted">Digite no formato HH:MM (ex: 08:30)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-warning" onclick="salvarEdicao()">
                        <i class="bi bi-save"></i> Salvar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Exclusão -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirmar Exclusão</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir esta revisão?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" onclick="confirmarExclusao()">
                        <i class="bi bi-trash"></i> Excluir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let tarefas = [];
        let allSubitens = [];
        let allCategorias = [];
        let deleteId = null;
        
        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

        // ✅ INICIALIZAÇÃO COM DATA EM FORMATO BRASILEIRO
        document.addEventListener('DOMContentLoaded', () => {
            const hoje = new Date();
            const dia = String(hoje.getDate()).padStart(2, '0');
            const mes = String(hoje.getMonth() + 1).padStart(2, '0');
            const ano = hoje.getFullYear();
            const dataFormatoBR = `${dia}/${mes}/${ano}`;
            
            document.getElementById('dataGeral').value = dataFormatoBR;
            document.getElementById('dataInicio').value = dataFormatoBR;
            document.getElementById('dataFim').value = dataFormatoBR;
            
            loadFuncionarios();
            loadCategorias();
            loadSubitens();
            loadRevisoes();
        });

// 🔥 FORMATAR INPUT AUTOMATICAMENTE ENQUANTO DIGITA (ACEITA FORMATO SIMPLIFICADO!)
function formatTimeInput(input) {
    let value = input.value.replace(/[^\d:]/g, ''); // Remove tudo exceto números e ":"
    
    // Remover ":" duplicados
    const colonCount = (value.match(/:/g) || []).length;
    if (colonCount > 1) {
        value = value.replace(/:.*:/, ':'); // Remove ":" extras
    }
    
    // Formatar automaticamente
    if (value.length >= 2 && !value.includes(':')) {
        // Auto-adicionar ":" após 2 dígitos
        const hours = value.substring(0, 2);
        const minutes = value.substring(2, 4);
        value = hours + (minutes ? ':' + minutes : '');
    }
    
    // Limitar a 5 caracteres (HH:MM)
    if (value.length > 5) {
        value = value.substring(0, 5);
    }
    
    input.value = value;
    
    // Completar com zeros ao perder foco (onblur)
    // Isso será feito em outra função
}

        // 🔥 VALIDAR E CONVERTER HH:MM PARA DECIMAL (para salvar no banco)
        function timeToDecimal(timeStr) {
            if (!timeStr) return 0;
            
            // Remove tudo que não é número ou :
            timeStr = timeStr.replace(/[^\d:]/g, '');
            
            const parts = timeStr.split(':');
            if (parts.length !== 2) return 0;
            
            const hours = parseInt(parts[0]) || 0;
            const minutes = parseInt(parts[1]) || 0;
            
            // Validação
            if (hours < 0 || hours > 24) {
                alert('⚠️ Horas deve estar entre 00 e 24!');
                return 0;
            }
            if (minutes < 0 || minutes > 59) {
                alert('⚠️ Minutos deve estar entre 00 e 59!');
                return 0;
            }
            
            return hours + (minutes / 60);
        }

        // ⚡ FUNÇÃO PARA ATALHOS RÁPIDOS
function setHoraRapida(valor) {
    const input = document.getElementById('horasTrabalhadasInput');
    input.value = valor;
    updateHourDisplay();
    
    // Adicionar feedback visual
    input.classList.add('border-success');
    input.classList.add('border-3');
    setTimeout(() => {
        input.classList.remove('border-success');
        input.classList.remove('border-3');
    }, 500);
}
// 🔥 COMPLETAR COM ZEROS À ESQUERDA AO SAIR DO CAMPO
function completarZeros(input) {
    let value = input.value.trim();
    
    if (!value || !value.includes(':')) {
        return;
    }
    
    const [horas, minutos] = value.split(':');
    
    if (horas && minutos) {
        // Completar horas e minutos com zeros
        const h = horas.padStart(2, '0');
        const m = minutos.padStart(2, '0');
        
        // Validar
        const horasNum = parseInt(h);
        const minutosNum = parseInt(m);
        
        if (horasNum >= 0 && horasNum <= 99 && minutosNum >= 0 && minutosNum <= 59) {
            input.value = `${h}:${m}`;
            updateHourDisplay();
        } else {
            alert('⚠️ Formato inválido! Use 00:00 até 99:59');
            input.value = '';
            updateHourDisplay();
        }
    }
}



        // 🔥 CONVERTER DECIMAL PARA HH:MM (para mostrar na tela)
        function decimalToTime(decimal) {
            if (!decimal) return '00:00';
            const hours = Math.floor(decimal);
            const minutes = Math.round((decimal - hours) * 60);
            return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
        }

// 🔥 ATUALIZAR DISPLAY DE HORAS (COM INDICADOR DECIMAL)
function updateHourDisplay() {
    const valor = document.getElementById('horasTrabalhadasInput').value;
    const display = document.getElementById('hourDisplay');
    
    // Atualizar display principal
    display.textContent = valor || '00:00';
    
    // Calcular e mostrar equivalente decimal (se houver)
    const horaDecimalDiv = document.getElementById('hourDisplayDecimal');
    if (horaDecimalDiv) {
        if (valor && valor.includes(':')) {
            const decimal = timeToDecimal(valor);
            if (decimal > 0) {
                horaDecimalDiv.textContent = `(${decimal.toFixed(2)}h decimal)`;
                horaDecimalDiv.style.display = 'block';
            } else {
                horaDecimalDiv.style.display = 'none';
            }
        } else {
            horaDecimalDiv.style.display = 'none';
        }
    }

    // Recalcular desempenho ao atualizar horas
    if (tarefas && tarefas.length > 0) calcularDesempenhoPreview();
}
        async function loadFuncionarios() {
            const response = await fetch('api.php?action=getFuncionarios');
            const data = await response.json();
            
            if (data.success && data.data) {
                const selects = [
                    document.getElementById('funcionarioGeral'),
                    document.getElementById('funcionarioFiltro'),
                    document.getElementById('editFuncionario')
                ];
                
                selects.forEach(select => {
                    const valorAtual = select.value;
                    const placeholder = select.id === 'funcionarioGeral' || select.id === 'editFuncionario' 
                        ? '<option value="">Selecione...</option>' 
                        : '<option value="">Todos</option>';
                    
                    select.innerHTML = placeholder;
                    data.data.forEach(func => {
                        const opt = new Option(func.nome, func.id);
                        select.add(opt);
                    });
                    
                    if (valorAtual) select.value = valorAtual;
                });
            }
        }

        async function loadCategorias() {
            const response = await fetch('api.php?action=getCategorias');
            const data = await response.json();
            
            if (data.success && data.data) {
                allCategorias = data.data;
                const selects = [document.getElementById('categoriaFiltro'), document.getElementById('categoryFilter')];
                
                selects.forEach((select, idx) => {
                    select.innerHTML = idx === 0 ? '<option value="">Todas</option>' : '<option value="">1º Categoria</option>';
                    data.data.forEach(cat => {
                        select.add(new Option(`${cat.codigo} - ${cat.nome}`, cat.id));
                    });
                });
            }
        }

        async function loadSubitens() {
            const response = await fetch('api.php?action=getSubitens');
            const data = await response.json();
            
            if (data.success && data.data) {
                allSubitens = data.data;
            }
        }

        // BUSCA RÁPIDA
        document.getElementById('itemSearch').addEventListener('input', (e) => {
            const termo = e.target.value.toLowerCase().trim();
            const resultados = document.getElementById('searchResults');
            
            if (termo.length < 2) {
                resultados.style.display = 'none';
                return;
            }
            
            const filtrados = allSubitens.filter(item => 
                item.descricao.toLowerCase().includes(termo) ||
                item.categoria_codigo.toLowerCase().includes(termo) ||
                item.ordem.toString().includes(termo)
            );
            
            if (filtrados.length > 0) {
                resultados.innerHTML = filtrados.map(item => `
                    <div class="search-result" onclick='selectItem(${JSON.stringify(item).replace(/'/g, "&apos;")})'>
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>${item.descricao}</strong><br>
                                <span class="badge badge-cat bg-primary">${item.categoria_codigo}</span>
                                <small class="text-muted">Meta: ${item.meta_por_hora}/h</small>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </div>
                `).join('');
                resultados.style.display = 'block';
            } else {
                resultados.innerHTML = '<div class="p-3 text-muted text-center">Nenhum item encontrado</div>';
                resultados.style.display = 'block';
            }
        });

        // FILTRO POR CATEGORIA
        function loadItemsByCategory() {
            const catId = document.getElementById('categoryFilter').value;
            const itemSelect = document.getElementById('itemSelect');
            
            itemSelect.innerHTML = '<option value="">2º Item</option>';
            
            if (!catId) return;
            
            const filtrados = allSubitens.filter(item => item.categoria_id == catId);
            filtrados.forEach(item => {
                const opt = new Option(`${item.ordem} - ${item.descricao}`, item.id);
                opt.dataset.item = JSON.stringify(item);
                itemSelect.add(opt);
            });
        }

        function selectItemFromSelect() {
            const select = document.getElementById('itemSelect');
            const selectedOption = select.options[select.selectedIndex];
            
            if (!selectedOption.value) return;
            
            const item = JSON.parse(selectedOption.dataset.item);
            selectItem(item);
        }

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
            const quantidade = parseInt(document.getElementById('quantidadeTarefa').value);
            
            if (!subitemId) {
                alert('⚠️ Selecione um item primeiro!');
                return;
            }
            
            if (!quantidade || quantidade <= 0) {
                alert('⚠️ Digite uma quantidade válida!');
                return;
            }
            
            const item = allSubitens.find(i => i.id == subitemId);
            
            tarefas.push({
                subitem_id: subitemId,
                descricao: item.descricao,
                categoria: item.categoria_codigo,
                quantidade: quantidade,
                meta_por_hora: item.meta_por_hora
            });
            
            atualizarListaTarefas();
            
            // Limpar seleção
            document.getElementById('selectedSubitemId').value = '';
            document.getElementById('quantidadeTarefa').value = '';
            document.getElementById('selectedItemDisplay').style.display = 'none';
            document.getElementById('categoryFilter').value = '';
            document.getElementById('itemSelect').innerHTML = '<option value="">2º Item</option>';
        }

        function atualizarListaTarefas() {
            const lista = document.getElementById('tasksList');
            document.getElementById('taskCount').textContent = tarefas.length;
            
            if (tarefas.length === 0) {
                lista.innerHTML = '';
                document.getElementById('desempenhoPreview').style.display = 'none';
                return;
            }
            
            lista.innerHTML = tarefas.map((tarefa, index) => `
                <div class="task-item">
                    <button class="btn btn-sm btn-danger remove-task" onclick="removerTarefa(${index})">
                        <i class="bi bi-x"></i>
                    </button>
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <strong>${tarefa.descricao}</strong><br>
                            <span class="badge bg-primary">${tarefa.categoria}</span>
                            <span class="task-item-meta ms-1">Meta: <strong>${tarefa.meta_por_hora}/h</strong></span>
                        </div>
                        <div class="col-md-5 text-end">
                            <span class="badge bg-success fs-6">${formatNumber(tarefa.quantidade)} unidades</span>
                        </div>
                    </div>
                </div>
            `).join('');

            // 🔥 CALCULAR E EXIBIR DESEMPENHO EM TEMPO REAL
            calcularDesempenhoPreview();
        }

        function calcularDesempenhoPreview() {
            const preview = document.getElementById('desempenhoPreview');
            if (tarefas.length === 0) {
                preview.style.display = 'none';
                return;
            }

            // Pegar horas trabalhadas do input
            const horasTime = document.getElementById('horasTrabalhadasInput').value;
            const horasTrabalhadas = timeToDecimal(horasTime);

            // Calcular horasGastas totais (mesma fórmula do dashboard)
            let totalHorasGastas = 0;
            const detalhes = tarefas.map(t => {
                const metaPorHora = parseFloat(t.meta_por_hora) || 0;
                const horasGastas = metaPorHora > 0 ? t.quantidade / metaPorHora : 0;
                totalHorasGastas += horasGastas;
                return { ...t, horasGastas };
            });

            // Eficiência geral
            let eficiencia = 0;
            let semHoras = false;
            if (horasTrabalhadas > 0) {
                eficiencia = (totalHorasGastas / horasTrabalhadas) * 100;
            } else {
                semHoras = true;
            }

            const ef = Math.round(eficiencia);
            const cor = ef >= 100 ? '#28a745' : ef >= 80 ? '#ffc107' : '#dc3545';
            const emoji = ef >= 100 ? '🔥' : ef >= 80 ? '⚠️' : '📉';
            const label = ef >= 100 ? 'Acima da meta!' : ef >= 80 ? 'Perto da meta' : 'Abaixo da meta';
            const larguraBarra = Math.min(ef, 150); // cap visual em 150%

            const linhasDetalhes = detalhes.map(t => {
                if (!horasTrabalhadas || !t.meta_por_hora) return '';
                const efT = ((t.horasGastas / horasTrabalhadas) * 100);
                const efTxt = efT.toFixed(0) + '%';
                const corT = efT >= 100 ? 'success' : efT >= 80 ? 'warning' : 'danger';
                return `<span class="badge bg-${corT} badge-efic-tarefa me-1">${t.categoria} ${efTxt}</span>`;
            }).join('');

            preview.style.display = 'block';
            preview.innerHTML = `
                <div class="desempenho-preview">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="perc-label mb-1"><i class="bi bi-speedometer2"></i> Desempenho Atual</div>
                            <div class="perc-value" style="color: ${cor};">
                                ${semHoras ? '--' : ef + '%'}
                            </div>
                            <div style="font-size:0.85rem; opacity:0.8; margin-top:4px;">${semHoras ? 'Informe as horas trabalhadas' : emoji + ' ' + label}</div>
                        </div>
                        <div class="col">
                            ${semHoras ? `<div style="opacity:0.5; font-size:0.85rem;">Preencha o campo de horas para ver o desempenho.</div>` : `
                            <div class="desempenho-barra-container">
                                <div class="desempenho-barra" style="width: ${Math.min(larguraBarra / 1.5, 100)}%; background: ${cor};"></div>
                            </div>
                            <div style="font-size:0.78rem; opacity:0.65;">${tarefas.length} tarefa(s) · Horas computadas: ${decimalToTime(totalHorasGastas)} de ${horasTime}</div>
                            <div class="mt-2">${linhasDetalhes}</div>
                            `}
                        </div>
                    </div>
                </div>
            `;
        }

        function removerTarefa(index) {
            tarefas.splice(index, 1);
            atualizarListaTarefas();
        }

        async function salvarTodasTarefas() {
            if (tarefas.length === 0) {
                alert('⚠️ Adicione pelo menos uma tarefa!');
                return;
            }
            
            const dataBR = document.getElementById('dataGeral').value;
            const funcionarioId = document.getElementById('funcionarioGeral').value;
            const horasTime = document.getElementById('horasTrabalhadasInput').value;
            
            if (!dataBR || !funcionarioId || !horasTime) {
                alert('⚠️ Preencha Data, Funcionário e Horas Trabalhadas!');
                return;
            }
            
            // 🔥 CONVERTER DATA BR PARA FORMATO AMERICANO (AAAA-MM-DD)
            const data = dataBRparaUS(dataBR);
            if (!data) {
                alert('⚠️ Data inválida! Use o formato DD/MM/AAAA');
                return;
            }
            
            // 🔥 CONVERTER HH:MM PARA DECIMAL
            const horasTrabalhadas = timeToDecimal(horasTime);
            
            if (horasTrabalhadas <= 0) {
                alert('⚠️ Horas trabalhadas deve ser maior que zero!');
                return;
            }
            
            // Hora atual para registro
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
                formData.append('horas_trabalhadas', horasTrabalhadas.toFixed(2));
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
                
                // 🔥 RESETAR DATA PARA FORMATO BRASILEIRO
                const hoje = new Date();
                const dia = String(hoje.getDate()).padStart(2, '0');
                const mes = String(hoje.getMonth() + 1).padStart(2, '0');
                const ano = hoje.getFullYear();
                document.getElementById('dataGeral').value = `${dia}/${mes}/${ano}`;
                
                document.getElementById('funcionarioGeral').value = '';
                document.getElementById('horasTrabalhadasInput').value = '';
                updateHourDisplay();
                
                loadRevisoes();
            } else {
                alert('❌ Erro ao salvar as tarefas!');
            }
        }

        async function loadRevisoes() {
            // 🔥 CONVERTER DATAS BR PARA FORMATO AMERICANO
            const dataInicioBR = document.getElementById('dataInicio').value;
            const dataFimBR = document.getElementById('dataFim').value;
            const dataInicio = dataBRparaUS(dataInicioBR);
            const dataFim = dataBRparaUS(dataFimBR);
            
            const params = new URLSearchParams({
                action: 'getRevisoes',
                data_inicio: dataInicio,
                data_fim: dataFim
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

                // 🔥 CALCULAR DESEMPENHO POR FUNCIONÁRIO+DATA (mesma lógica do dashboard)
                const subitemMap = {};
                allSubitens.forEach(s => { subitemMap[s.id] = s; });

                // Agrupar por funcionário+data: contar tarefas e acumular horasGastas totais
                const periodos = {};
                data.data.forEach(r => {
                    const chave = `${r.funcionario_id}|${r.data_entrega}`;
                    if (!periodos[chave]) {
                        periodos[chave] = {
                            horasTrabalhadas: parseFloat(r.horas_trabalhadas) || 0,
                            horasGastas: 0,
                            count: 0
                        };
                    }
                    const sub = subitemMap[r.subitem_id];
                    const meta = sub ? (parseFloat(sub.meta_por_hora) || 0) : 0;
                    const qtd = parseInt(r.quantidade) || 0;
                    const hg = meta > 0 ? qtd / meta : 0;
                    periodos[chave].horasGastas += hg;
                    periodos[chave].count++;
                });

                data.data.forEach(r => {
                    const horasDisplay = r.horas_trabalhadas 
                        ? decimalToTime(parseFloat(r.horas_trabalhadas))
                        : '-';

                    // 🔥 MESMA LÓGICA DO DASHBOARD: tarefa única vs múltiplas
                    const chave = `${r.funcionario_id}|${r.data_entrega}`;
                    const periodo = periodos[chave];
                    const sub = subitemMap[r.subitem_id];
                    const meta = sub ? (parseFloat(sub.meta_por_hora) || 0) : 0;
                    const qtd = parseInt(r.quantidade) || 0;
                    const horasGastasTarefa = meta > 0 ? qtd / meta : 0;

                    let efHtml = '<span class="text-muted">-</span>';
                    if (periodo && periodo.horasTrabalhadas > 0) {
                        // Eficiência real desta tarefa (quantidade vs meta no tempo trabalhado)
                        const prodEsperada = meta * periodo.horasTrabalhadas;
                        const efReal = prodEsperada > 0 ? Math.round((qtd / prodEsperada) * 100) : 0;
                        const corEf = efReal >= 100 ? 'success' : efReal >= 80 ? 'warning' : 'danger';
                        const iconEf = efReal >= 100 ? '🔥' : efReal >= 80 ? '⚠️' : '📉';

                        if (periodo.count === 1) {
                            // Tarefa única: só eficiência real
                            efHtml = `<span class="badge bg-${corEf} badge-efic">${iconEf} ${efReal}%</span>`;
                        } else {
                            // Múltiplas tarefas: proporção + eficiência real
                            const proporcao = periodo.horasGastas > 0
                                ? Math.round((horasGastasTarefa / periodo.horasGastas) * 100)
                                : 0;
                            efHtml = `
                                <span class="badge bg-secondary badge-efic" title="Proporção desta tarefa no período">⬡ ${proporcao}% do período</span>
                                <br>
                                <span class="badge bg-${corEf} badge-efic mt-1" title="Eficiência real desta tarefa">${iconEf} ${efReal}%</span>
                            `;
                        }
                    }
                    
                    tbody.innerHTML += `
                        <tr>
                            <td>${formatDateBR(r.data_entrega)}</td>
                            <td><span class="badge bg-success">${r.funcionario_nome || 'N/A'}</span></td>
                            <td><span class="badge bg-primary">${r.categoria_codigo}</span></td>
                            <td><small>${r.subitem_descricao}</small></td>
                            <td class="text-center"><strong>${formatNumber(r.quantidade)}</strong></td>
                            <td class="text-center"><strong>${horasDisplay}</strong></td>
                            <td class="text-center">${efHtml}</td>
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
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3"></i>
                            <p class="mt-2">Nenhuma revisão encontrada</p>
                        </td>
                    </tr>
                `;
                document.getElementById('totalRevisoes').textContent = '0 registros';
            }
        }

        function editarRevisao(revisao) {
            document.getElementById('editId').value = revisao.id;
            document.getElementById('editFuncionario').value = revisao.funcionario_id || '';
            document.getElementById('editQuantidade').value = revisao.quantidade;
            document.getElementById('editData').value = revisao.data_entrega;
            
            // 🔥 CONVERTER DECIMAL PARA HH:MM
            const horasTime = decimalToTime(parseFloat(revisao.horas_trabalhadas) || 0);
            document.getElementById('editHorasTrabalhadas').value = horasTime;
            
            editModal.show();
        }

        async function salvarEdicao() {
            const id = document.getElementById('editId').value;
            const funcionarioId = document.getElementById('editFuncionario').value;
            const quantidade = document.getElementById('editQuantidade').value;
            const data = document.getElementById('editData').value;
            const horasTime = document.getElementById('editHorasTrabalhadas').value;
            
            // 🔥 CONVERTER HH:MM PARA DECIMAL
            const horasTrabalhadas = timeToDecimal(horasTime);
            
            const formData = new FormData();
            formData.append('action', 'updateRevisao');
            formData.append('id', id);
            formData.append('funcionario_id', funcionarioId);
            formData.append('quantidade', quantidade);
            formData.append('data_entrega', data);
            formData.append('horas_trabalhadas', horasTrabalhadas.toFixed(2));
            formData.append('hora_registro', new Date().toLocaleTimeString('pt-BR', {
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: false
            }));
            formData.append('observacao', '');
            
            const response = await fetch('api.php', { method: 'POST', body: formData });
            const data_resp = await response.json();
            
            if (data_resp.success) {
                alert('✅ ' + data_resp.message);
                editModal.hide();
                loadRevisoes();
            } else {
                alert('❌ Erro: ' + data_resp.message);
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

        function formatNumber(n) { 
            return new Intl.NumberFormat('pt-BR').format(n); 
        }
        
        // ✅ FORMATO BRASILEIRO: DD/MM/AAAA
        function formatDateBR(d) { 
            if (!d) return '-';
            const [ano, mes, dia] = d.split('-');
            return `${dia}/${mes}/${ano}`;
        }
        
        // 🔥 FORMATAR INPUT DE DATA ENQUANTO DIGITA (DD/MM/AAAA)
        function formatarDataBR(input) {
            let value = input.value.replace(/\D/g, ''); // Remove tudo que não é número
            
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2);
            }
            if (value.length >= 5) {
                value = value.substring(0, 5) + '/' + value.substring(5, 9);
            }
            
            input.value = value;
        }
        
        // 🔥 CONVERTER DATA BR (DD/MM/AAAA) PARA FORMATO AMERICANO (AAAA-MM-DD)
        function dataBRparaUS(dataBR) {
            if (!dataBR || dataBR.length !== 10) return '';
            const [dia, mes, ano] = dataBR.split('/');
            return `${ano}-${mes}-${dia}`;
        }
    </script>
</body>
</html>