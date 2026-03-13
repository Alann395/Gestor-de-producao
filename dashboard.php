<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard por HORA - CORRIGIDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
    <style>
        body { background: #f8f9fa; }
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .stat-card { padding: 20px; text-align: center; }
        .stat-value { font-size: 2.5rem; font-weight: bold; }
        .chart-card { background: white; border-radius: 15px; padding: 25px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container-fluid px-4 py-4">
        <div class="dashboard-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="bi bi-graph-up-arrow"></i> Dashboard POR HORA</h1>
                    <p class="mb-0">✅ Análise de produtividade e eficiência</p>
                </div>
                <a href="index.php" class="btn btn-light btn-lg">
                    <i class="bi bi-house-door"></i> Voltar
                </a>
            </div>
        </div>

        <!-- Filtros -->
        <div class="card">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-2">
                        <label class="form-label"><i class="bi bi-calendar"></i> Data</label>
                        <input type="date" class="form-control" id="dataFiltro">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><i class="bi bi-folder"></i> Categoria</label>
                        <select class="form-select" id="categoriaFiltro">
                            <option value="">Todas as Categorias</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><i class="bi bi-person"></i> Funcionário</label>
                        <select class="form-select" id="funcionarioFiltro">
                            <option value="">Todos os Funcionários</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100" onclick="aplicarFiltros()">
                            <i class="bi bi-search"></i> Filtrar
                        </button>
                    </div>
                   <div class="col-md-2 d-grid gap-2">
    <button class="btn btn-outline-secondary" onclick="filtrarHoje()">
        <i class="bi bi-calendar-day"></i> Hoje
    </button>
    <button class="btn btn-danger" onclick="exportRelatorioMensal()">
        <i class="bi bi-filetype-pdf"></i> Relatório MENSAL
    </button>
</div>
                </div>
            </div>
        </div>

        <!-- Stats Rápidos -->
        <div class="row">
            <div class="col-md-3">
                <div class="card stat-card border-start border-success border-4">
                    <div class="text-muted">Produção Total</div>
                    <div class="stat-value text-success" id="statProduzido">0</div>
                    <small class="text-muted">unidades produzidas</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-start border-warning border-4">
                    <div class="text-muted">Eficiência Média</div>
                    <div class="stat-value text-warning" id="statEficiencia">0%</div>
                    <small class="text-muted">da equipe</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-start border-info border-4">
                    <div class="text-muted">Produção/Hora</div>
                    <div class="stat-value text-info" id="statProdHora">0</div>
                    <small class="text-muted">un/h (média)</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-start border-danger border-4">
                    <div class="text-muted">Funcionários Ativos</div>
                    <div class="stat-value text-danger" id="statFunc">0</div>
                    <small class="text-muted">trabalhando hoje</small>
                </div>
            </div>
        </div>

        <!-- Gráfico Produção por HORA -->
        <div class="chart-card">
            <h5 class="mb-4"><i class="bi bi-clock-history"></i> Produção por Hora do Dia</h5>
            <div style="height: 300px;">
                <canvas id="chartHoras"></canvas>
            </div>
        </div>

        <!-- Desempenho por FUNCIONÁRIO -->
        <div class="chart-card">
            <h5 class="mb-4"><i class="bi bi-people-fill"></i> Ranking de Funcionários (Produção do Dia)</h5>
            <div style="height: 400px;" id="chartFuncionariosContainer">
                <canvas id="chartFuncionarios"></canvas>
            </div>
        </div>

        <!-- Tabela Detalhada -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-table"></i> Detalhamento por Funcionário e Tarefa</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> <strong>EFICIÊNCIA:</strong> 
                    Mede se o funcionário produziu o esperado no tempo trabalhado. 
                    <strong>&gt;100% = Produtividade acima da meta!</strong>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Data</th>
                                <th>Funcionário</th>
                                <th>Cat</th>
                                <th>Item</th>
                                <th class="text-center">Meta/H</th>
                                <th class="text-center">Qtd Prod.</th>
                                <th class="text-center">Horas Trab.</th>
                                <th class="text-center">Eficiência</th>
                            </tr>
                        </thead>
                        <tbody id="tabelaDetalhada"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Análise -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-trophy-fill"></i> TOP 3 Funcionários</h5>
                    </div>
                    <div class="card-body" id="top3"></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle-fill"></i> Atenção Necessária</h5>
                    </div>
                    <div class="card-body" id="atencao"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>
    
    <script> 

    // ✨ FUNÇÃO PARA CONVERTER HORAS DECIMAIS EM FORMATO HH:MM
    function formatarHorasHHMM(horasDecimal) {
        if (!horasDecimal || horasDecimal <= 0) return '00:00';
        
        const horas = Math.floor(horasDecimal);
        const minutos = Math.round((horasDecimal - horas) * 60);
        
        const horasStr = String(horas).padStart(2, '0');
        const minutosStr = String(minutos).padStart(2, '0');
        
        return `${horasStr}:${minutosStr}`;
    }

    let chartHoras, chartFuncionarios;
        let allSubitens = [];
        
        document.getElementById('dataFiltro').value = new Date().toISOString().split('T')[0];
        
        async function loadCategorias() {
            const response = await fetch('api.php?action=getCategorias');
            const data = await response.json();
            if (data.success && data.data) {
                const select = document.getElementById('categoriaFiltro');
                select.innerHTML = '<option value="">Todas as Categorias</option>';
                data.data.forEach(cat => select.add(new Option(`${cat.codigo} - ${cat.nome}`, cat.id)));
            }
        }
        
        async function loadFuncionarios() {
            const response = await fetch('api.php?action=getFuncionarios');
            const data = await response.json();
            if (data.success && data.data) {
                const select = document.getElementById('funcionarioFiltro');
                select.innerHTML = '<option value="">Todos os Funcionários</option>';
                data.data.forEach(func => select.add(new Option(func.nome, func.id)));
            }
        }
        
        async function loadSubitens() {
            const response = await fetch('api.php?action=getSubitens');
            const data = await response.json();
            if (data.success && data.data) {
                allSubitens = data.data;
            }
        }
        
        async function loadDashboard() {
            const data = document.getElementById('dataFiltro').value;
            const catId = document.getElementById('categoriaFiltro').value;
            const funcId = document.getElementById('funcionarioFiltro').value;
            
            const params = new URLSearchParams({ 
                action: 'getRevisoes',
                data_inicio: data,
                data_fim: data
            });
            if (catId) params.append('categoria_id', catId);
            if (funcId) params.append('funcionario_id', funcId);
            
            const response = await fetch(`api.php?${params}`);
            const result = await response.json();
            
            if (result.success && result.data) {
                processarDados(result.data);
            }
        }

        function processarDados(revisoes) {
            console.log('📊 Total de revisões recebidas:', revisoes.length);
            
            // Criar mapa de subitens
            const subitemMap = {};
            allSubitens.forEach(s => {
                subitemMap[s.id] = s;
            });
            
            const funcionariosMap = {};
            let totalProduzido = 0;
            let totalHorasTrabalhadas = 0;
            let totalHorasGastas = 0;
            
            // 🔥 NOVO: Agrupar por funcionário e data (SEM hora_inicio/hora_fim)
            const períodosPorFuncionário = {};
            
            revisoes.forEach((r, index) => {
                const funcNome = r.funcionario_nome || 'Sem Funcionário';
                const funcId = r.funcionario_id || 'sem_id';
                
                // Usar ID do funcionário + data como chave única
                const chavePeríodo = `${funcId}|${r.data_entrega}`;
                
                console.log(`Revisão ${index + 1}: ${funcNome} - ${r.subitem_descricao} - ${r.quantidade}`);
                
                if (!períodosPorFuncionário[chavePeríodo]) {
                    períodosPorFuncionário[chavePeríodo] = {
                        funcionario: funcNome,
                        funcionario_id: funcId,
                        data: r.data_entrega,
                        horasTrabalhadas: parseFloat(r.horas_trabalhadas) || 0, // 🔥 USA O CAMPO NOVO
                        tarefas: []
                    };
                }
                
                // Adicionar tarefa ao período
                const subitem = subitemMap[r.subitem_id];
                const metaPorHora = subitem ? (parseInt(subitem.meta_por_hora) || 0) : 0;
                const quantidade = parseInt(r.quantidade) || 0;
                
                // Calcular horas gastas teóricas
                let horasGastas = 0;
                if (metaPorHora > 0) {
                    horasGastas = quantidade / metaPorHora;
                }
                
                períodosPorFuncionário[chavePeríodo].tarefas.push({
                    ...r,
                    metaPorHora,
                    quantidade,
                    horasGastas
                });
            });
            
            console.log('📦 Períodos agrupados:', Object.keys(períodosPorFuncionário).length);
            
            // Processar dados por funcionário
            Object.values(períodosPorFuncionário).forEach(período => {
                const funcNome = período.funcionario;
                
                if (!funcionariosMap[funcNome]) {
                    funcionariosMap[funcNome] = {
                        nome: funcNome,
                        produzido: 0,
                        horasGastas: 0,
                        horasTrabalhadas: 0,
                        períodos: []
                    };
                }
                
                // Somar horas gastas de todas as tarefas do período
                const horasGastasPeriodo = período.tarefas.reduce((sum, t) => sum + t.horasGastas, 0);
                const produzidoPeriodo = período.tarefas.reduce((sum, t) => sum + t.quantidade, 0);
                
                funcionariosMap[funcNome].produzido += produzidoPeriodo;
                funcionariosMap[funcNome].horasGastas += horasGastasPeriodo;
                funcionariosMap[funcNome].horasTrabalhadas += período.horasTrabalhadas;
                
                funcionariosMap[funcNome].períodos.push({
                    data: período.data,
                    horasTrabalhadas: período.horasTrabalhadas,
                    horasGastas: horasGastasPeriodo,
                    tarefas: período.tarefas
                });
                
                totalProduzido += produzidoPeriodo;
                totalHorasGastas += horasGastasPeriodo;
            });
            
            // Calcular total de horas trabalhadas
            Object.values(funcionariosMap).forEach(func => {
                totalHorasTrabalhadas += func.horasTrabalhadas;
                console.log(`👤 ${func.nome}: ${func.produzido} un, ${formatarHorasHHMM(func.horasTrabalhadas)}`);
            });
            
            const ranking = Object.values(funcionariosMap).sort((a, b) => b.produzido - a.produzido);
            
            console.log('🏆 Ranking final:', ranking.length, 'funcionários');
            
            updateStats({
                produzido: totalProduzido,
                horasTrabalhadas: totalHorasTrabalhadas,
                horasGastas: totalHorasGastas,
                funcionariosAtivos: ranking.length
            });
            
            updateChartHoras(revisoes);
            updateChartFuncionarios(ranking);
            updateTabelaDetalhada(ranking);
            updateAnalises(ranking);
        }

        function updateStats(data) {
            const prodNum = parseInt(data.produzido) || 0;
            const horasTrab = parseFloat(data.horasTrabalhadas) || 0;
            const horasGast = parseFloat(data.horasGastas) || 0;
            const funcNum = parseInt(data.funcionariosAtivos) || 0;
            
            // 1. Produção Total
            document.getElementById('statProduzido').textContent = formatNumber(prodNum);
            
            // 2. Eficiência Média da Equipe
            const eficienciaMedia = horasTrab > 0 ? (horasGast / horasTrab) * 100 : 0;
            const eficienciaEl = document.getElementById('statEficiencia');
            eficienciaEl.textContent = eficienciaMedia.toFixed(0) + '%';
            eficienciaEl.className = 'stat-value ' + 
                (eficienciaMedia >= 100 ? 'text-success' : 
                 eficienciaMedia >= 80 ? 'text-warning' : 'text-danger');
            
            // 3. Produção por Hora (média)
            const prodPorHora = horasTrab > 0 ? Math.round(prodNum / horasTrab) : 0;
            document.getElementById('statProdHora').textContent = formatNumber(prodPorHora);
            
            // 4. Funcionários Ativos
            document.getElementById('statFunc').textContent = funcNum;
        }
        
        function updateChartHoras(revisoes) {
            const ctx = document.getElementById('chartHoras').getContext('2d');
            if (chartHoras) chartHoras.destroy();
            
            const horas = Array.from({length: 24}, (_, i) => i + 'h');
            const quantidades = Array(24).fill(0);
            
            revisoes.forEach(r => {
                if (r.hora_registro) {
                    const hora = parseInt(r.hora_registro.split(':')[0]);
                    if (hora >= 0 && hora < 24) quantidades[hora] += parseInt(r.quantidade) || 0;
                }
            });
            
            const backgroundColors = quantidades.map(q => {
                if (q === 0) return 'rgba(200, 200, 200, 0.3)';
                if (q > 500) return 'rgba(76, 175, 80, 0.7)';
                if (q > 200) return 'rgba(255, 193, 7, 0.7)';
                return 'rgba(33, 150, 243, 0.7)';
            });
            
            chartHoras = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: horas,
                    datasets: [{ label: 'Produção', data: quantidades, backgroundColor: backgroundColors }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
        
        function updateChartFuncionarios(ranking) {
            const container = document.getElementById('chartFuncionariosContainer');
            
            if (!ranking || ranking.length === 0) {
                container.innerHTML = '<div class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1"></i><p class="mt-3">Sem dados</p></div>';
                return;
            }
            
            container.innerHTML = '<canvas id="chartFuncionarios"></canvas>';
            const ctx = document.getElementById('chartFuncionarios').getContext('2d');
            
            const nomes = ranking.map(r => r.nome);
            const quantidades = ranking.map(r => r.produzido);
            
            chartFuncionarios = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: nomes,
                    datasets: [{
                        label: 'Produção',
                        data: quantidades,
                        backgroundColor: ['rgba(255,193,7,0.8)', 'rgba(192,192,192,0.8)', 'rgba(205,127,50,0.8)', 
                                         'rgba(75,192,192,0.8)', 'rgba(54,162,235,0.8)', 'rgba(153,102,255,0.8)']
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true } }
                }
            });
        }

        function updateTabelaDetalhada(ranking) {
            const tbody = document.getElementById('tabelaDetalhada');
            tbody.innerHTML = '';
            
            ranking.forEach(func => {
                // Eficiência geral do funcionário
                const eficienciaGeral = func.horasTrabalhadas > 0 
                    ? (func.horasGastas / func.horasTrabalhadas) * 100 
                    : 0;
                
                const corGeral = eficienciaGeral >= 100 ? 'success' : 
                                eficienciaGeral >= 80 ? 'warning' : 'danger';
                
                // Cabeçalho do funcionário
                tbody.innerHTML += `
                    <tr class="table-primary fw-bold">
                        <td colspan="8">
                            <i class="bi bi-person-fill"></i> <strong class="fs-5">${func.nome}</strong>
                            <span class="float-end">
                                <span class="badge bg-dark me-2">${formatarHorasHHMM(func.horasTrabalhadas)} trabalhadas</span>
                                <span class="badge bg-success me-2">${formatNumber(func.produzido)} unidades</span>
                                <span class="badge bg-${corGeral} fs-6">${eficienciaGeral.toFixed(0)}% eficiência</span>
                                ${eficienciaGeral > 100 ? ' 🔥' : ''}
                            </span>
                        </td>
                    </tr>
                `;
                
                // Percorrer cada período de trabalho
                func.períodos.forEach((período, pIdx) => {
                    const eficiênciaPeriodo = período.horasTrabalhadas > 0 
                        ? (período.horasGastas / período.horasTrabalhadas) * 100 
                        : 0;
                    
                    // Se há múltiplas tarefas no mesmo período, mostrar cabeçalho do período
                    if (período.tarefas.length > 1) {
                        const corPeriodo = eficiênciaPeriodo >= 100 ? 'success' : 
                                          eficiênciaPeriodo >= 80 ? 'warning' : 'info';
                        
                        tbody.innerHTML += `
                            <tr class="table-light">
                                <td colspan="8">
                                    <strong>📅 Data: ${formatDate(período.data)}</strong> 
                                    <span class="badge bg-secondary">${período.tarefas.length} tarefas</span>
                                    <span class="badge bg-dark">${formatarHorasHHMM(período.horasTrabalhadas)}</span>
                                    <span class="badge bg-${corPeriodo}">${eficiênciaPeriodo.toFixed(0)}%</span>
                                    ${eficiênciaPeriodo > 100 ? ' 🔥' : ''}
                                </td>
                            </tr>
                        `;
                    }
                    
                    // Detalhamento de cada tarefa do período
                    período.tarefas.forEach((tarefa, idx) => {
                        // Calcular eficiência desta tarefa
                        const produtividadeEsperada = tarefa.metaPorHora * período.horasTrabalhadas;
                        const eficiênciaTarefa = produtividadeEsperada > 0 
                            ? (tarefa.quantidade / produtividadeEsperada) * 100 
                            : 0;
                        
                        let emoji = '';
                        let corStatus = 'info';
                        let statusTexto = '';
                        
                        if (período.tarefas.length > 1) {
                            // Múltiplas tarefas: mostrar proporção
                            const proporcao = (tarefa.horasGastas / período.horasGastas) * 100;
                            emoji = idx === 0 ? '1️⃣' : idx === 1 ? '2️⃣' : idx === 2 ? '3️⃣' : '➡️';
                            statusTexto = `${proporcao.toFixed(0)}% do período`;
                            corStatus = 'secondary';
                        } else {
                            // Tarefa única
                            if (eficiênciaTarefa >= 100) {
                                emoji = '✅';
                                statusTexto = `${eficiênciaTarefa.toFixed(0)}%`;
                                corStatus = 'success';
                            } else if (eficiênciaTarefa >= 80) {
                                emoji = '⚠️';
                                statusTexto = `${eficiênciaTarefa.toFixed(0)}%`;
                                corStatus = 'warning';
                            } else {
                                emoji = '❌';
                                statusTexto = `${eficiênciaTarefa.toFixed(0)}%`;
                                corStatus = 'danger';
                            }
                        }
                        
                        tbody.innerHTML += `
                            <tr>
                                <td>${formatDate(tarefa.data_entrega)}</td>
                                <td>${período.tarefas.length > 1 ? '<small class="text-muted">└─</small>' : ''}</td>
                                <td><span class="badge bg-primary">${tarefa.categoria_codigo}</span></td>
                                <td><strong>${tarefa.subitem_descricao}</strong></td>
                                <td class="text-center"><span class="badge bg-info">${tarefa.metaPorHora}/h</span></td>
                                <td class="text-center"><span class="badge bg-success fs-6">${formatNumber(tarefa.quantidade)}</span></td>
                                <td class="text-center">
                                    ${período.tarefas.length === 1 ? `<span class="badge bg-dark">${formatarHorasHHMM(período.horasTrabalhadas)}</span>` : '<small class="text-muted">-</small>'}
                                </td>
                                <td class="text-center">
                                    ${emoji} <span class="badge bg-${corStatus}">${statusTexto}</span>
                                </td>
                            </tr>
                        `;
                    });
                });
                
                // Linha separadora entre funcionários
                tbody.innerHTML += '<tr><td colspan="8" style="height: 15px; background: #e9ecef;"></td></tr>';
            });
            
            if (tbody.innerHTML === '') {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-5"><i class="bi bi-inbox fs-1 d-block mb-3"></i>Nenhum registro encontrado</td></tr>';
            }
        }
function updateAnalises(ranking) {
            const top3El = document.getElementById('top3');
            const atencaoEl = document.getElementById('atencao');
            
            if (!ranking || ranking.length === 0) {
                top3El.innerHTML = '<p class="text-muted">Sem dados</p>';
                atencaoEl.innerHTML = '<p class="text-muted">Sem dados</p>';
                return;
            }
            
            // TOP 3
            const medalhas = ['🥇', '🥈', '🥉'];
            top3El.innerHTML = ranking.slice(0, 3).map((r, i) => {
                const eficiencia = r.horasTrabalhadas > 0 ? (r.horasGastas / r.horasTrabalhadas) * 100 : 0;
                const cor = eficiencia >= 100 ? 'success' : eficiencia >= 80 ? 'warning' : 'danger';
                
                return `
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3 border-bottom">
                        <div>
                            <span class="fs-4">${medalhas[i]}</span> 
                            <strong>${r.nome}</strong>
                            <br><small class="text-muted">Trabalhou: ${formatarHorasHHMM(r.horasTrabalhadas)} | Produção: ${formatNumber(r.produzido)} un</small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-${cor} fs-4">${eficiencia.toFixed(0)}%</span>
                            ${eficiencia > 100 ? '<br><small class="text-success">🔥 Acima da meta!</small>' : ''}
                        </div>
                    </div>
                `;
            }).join('');
            
            // ATENÇÃO - Eficiência abaixo de 70%
            const abaixoDaMeta = ranking.filter(r => {
                return r.horasTrabalhadas > 0 && (r.horasGastas / r.horasTrabalhadas) * 100 < 70;
            });
            
            if (abaixoDaMeta.length > 0) {
                atencaoEl.innerHTML = abaixoDaMeta.map(r => {
                    const eficiencia = (r.horasGastas / r.horasTrabalhadas) * 100;
                    
                    return `
                        <div class="alert alert-warning mb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>⚠️ ${r.nome}</strong>
                                    <br>
                                    <small>
                                        Trabalhou: <strong>${formatarHorasHHMM(r.horasTrabalhadas)}</strong> | 
                                        Produzido: <strong>${formatNumber(r.produzido)} un</strong>
                                    </small>
                                </div>
                                <div>
                                    <span class="badge bg-danger fs-5">${eficiencia.toFixed(0)}%</span>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                atencaoEl.innerHTML = `
                    <div class="alert alert-success mb-0">
                        <h5 class="alert-heading"><i class="bi bi-check-circle-fill"></i> Excelente!</h5>
                        <p class="mb-0">Todos acima de 70% de eficiência! 🎉</p>
                    </div>
                `;
            }
        }
        
        function aplicarFiltros() { loadDashboard(); }
        function filtrarHoje() {
            document.getElementById('dataFiltro').value = new Date().toISOString().split('T')[0];
            loadDashboard();
        }
        function formatNumber(num) { return new Intl.NumberFormat('pt-BR').format(num); }
        function formatDate(d) { return new Date(d + 'T00:00:00').toLocaleDateString('pt-BR'); }
        
        document.addEventListener('DOMContentLoaded', () => {
            Promise.all([loadCategorias(), loadFuncionarios(), loadSubitens()]).then(loadDashboard);
        });

        // 🔥 RELATÓRIO MENSAL CORRIGIDO
        async function exportRelatorioMensal() {
    const dataBase = document.getElementById('dataFiltro').value || new Date().toISOString().split('T')[0];
    const baseDate = new Date(dataBase + 'T00:00:00');
    const year = baseDate.getFullYear();
    const month = baseDate.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const pad = (n) => String(n).padStart(2, '0');
    const ymd = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    const data_inicio = ymd(firstDay);
    const data_fim = ymd(lastDay);
    const totalDias = lastDay.getDate();

    // Carregar subitens
    if (!allSubitens || allSubitens.length === 0) {
        await loadSubitens();
    }
    const subitemMap = {};
    allSubitens.forEach(s => { subitemMap[s.id] = s; });

    // Buscar funcionários COM TURNO
    const funcResp = await fetch('api.php?action=getFuncionarios');
    const funcData = await funcResp.json();
    const funcionariosMap = {};
    if (funcData.success && funcData.data) {
        funcData.data.forEach(f => {
            funcionariosMap[f.nome] = {
                turno: f.turno || 'DIURNO',
                matricula: f.matricula
            };
        });
    }

    // Buscar revisões do mês
    const params = new URLSearchParams({
        action: 'getRevisoes',
        data_inicio,
        data_fim
    });
    const resp = await fetch(`api.php?${params}`);
    const result = await resp.json();
    const revisoes = (result && result.success && result.data) ? result.data : [];

    // 🔥 AGRUPAMENTO CORRIGIDO - USA horas_trabalhadas
    const mapa = {};
    const períodosPorFunc = {};
    
    revisoes.forEach(r => {
        const funcNome = r.funcionario_nome || 'Sem Funcionário';
        const dia = parseInt(r.data_entrega.split('-')[2], 10);
        const chave = `${funcNome}|${r.data_entrega}`;
        
        if (!períodosPorFunc[chave]) {
            períodosPorFunc[chave] = {
                funcNome,
                dia,
                horasTrabalhadas: parseFloat(r.horas_trabalhadas) || 0, // 🔥 USA O CAMPO NOVO
                tarefas: []
            };
        }
        
        const sub = subitemMap[r.subitem_id];
        const metaPorHora = sub ? (parseInt(sub.meta_por_hora) || 0) : 0;
        const quantidade = parseInt(r.quantidade) || 0;
        const horasGastas = metaPorHora > 0 ? (quantidade / metaPorHora) : 0;
        períodosPorFunc[chave].tarefas.push({ metaPorHora, quantidade, horasGastas });
    });

    // Acumular por funcionário e dia
    Object.values(períodosPorFunc).forEach(p => {
        const func = p.funcNome;
        const dia = p.dia;
        const horasGast = p.tarefas.reduce((s, t) => s + t.horasGastas, 0);
        
        if (!mapa[func]) mapa[func] = {};
        if (!mapa[func][dia]) mapa[func][dia] = { horasTrab: 0, horasGast: 0 };
        
        mapa[func][dia].horasTrab += p.horasTrabalhadas;
        mapa[func][dia].horasGast += horasGast;
    });

    // GERAR PDF BONITO
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });

    const meses = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 
                   'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];

    // CABEÇALHO BONITO
    doc.setFillColor(103, 126, 234);
    doc.rect(0, 0, 842, 60, 'F');
    
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(20);
    doc.setFont(undefined, 'bold');
    doc.text(`Relatorio Mensal de Eficiencia`, 40, 30);
    
    doc.setFontSize(14);
    doc.setFont(undefined, 'normal');
    doc.text(`${meses[month]} de ${year}`, 40, 50);

    // LEGENDA CORRIGIDA
    let yPos = 80;
    doc.setTextColor(0, 0, 0);
    doc.setFontSize(10);
    doc.setFont(undefined, 'bold');
    doc.text('Legenda:', 40, yPos);
    
    yPos += 15;
    doc.setFont(undefined, 'normal');
    
    // Legenda Diurno / 1º Turno
    doc.setFillColor(255, 255, 255);
    doc.rect(40, yPos - 8, 15, 12, 'F');
    doc.setDrawColor(200, 200, 200);
    doc.rect(40, yPos - 8, 15, 12, 'S');
    doc.text('1º Turno', 60, yPos);
    
    // Legenda Noturno (ROXO)
    const corRoxoNoturno = [128, 0, 128];
    doc.setFillColor(...corRoxoNoturno); 
    doc.rect(120, yPos - 8, 15, 12, 'F');
    doc.text('2º Turno', 140, yPos);
    doc.setTextColor(0, 0, 0);
    
    // TABELA
    yPos += 25;
    const headers = ['Funcionario'];
    for (let d = 1; d <= totalDias; d++) headers.push(String(d));

    const linhasDiurno = [];
    const linhasNoturno = [];

    Object.keys(mapa).sort().forEach(func => {
        const turno = funcionariosMap[func]?.turno || 'DIURNO';
        const row = [func];
        
        for (let d = 1; d <= totalDias; d++) {
            const cel = mapa[func][d];
            if (!cel || cel.horasTrab <= 0) {
                row.push('');
            } else {
                const ef = (cel.horasGast / cel.horasTrab) * 100;
                row.push(Math.round(ef) + '%');
            }
        }
        
        if (turno === 'NOTURNO') {
            linhasNoturno.push(row);
        } else {
            linhasDiurno.push(row);
        }
    });

    // Combinar: Diurnos primeiro, depois Noturnos
    const linhas = [...linhasDiurno, ...linhasNoturno];

    doc.autoTable({
        head: [headers],
        body: linhas,
        startY: yPos,
        styles: {
            fontSize: 7,
            cellPadding: 3,
            halign: 'center',
            valign: 'middle',
            lineColor: [200, 200, 200],
            lineWidth: 0.5
        },
        headStyles: {
            fillColor: [33, 37, 41],
            textColor: 255,
            fontStyle: 'bold',
            fontSize: 8
        },
        columnStyles: {
            0: { cellWidth: 120, halign: 'left', fontStyle: 'bold' }
        },
        didParseCell: function(data) {
            // Pintar linha de funcionários noturnos
            if (data.section === 'body' && data.column.index === 0) {
                const funcNome = data.cell.raw;
                const turno = funcionariosMap[funcNome]?.turno || 'DIURNO';
                
                if (turno === 'NOTURNO') {
                    const corRoxoNoturno = [128, 0, 128];
                    data.cell.styles.fillColor = corRoxoNoturno;
                    data.cell.styles.textColor = [255, 255, 255];
                }
            }
        },
        margin: { left: 20, right: 20, top: 10, bottom: 30 }
    });

    // RODAPÉ
    const pageCount = doc.internal.getNumberOfPages();
    for (let i = 1; i <= pageCount; i++) {
        doc.setPage(i);
        doc.setFontSize(8);
        doc.setTextColor(128, 128, 128);
        doc.text(`Pagina ${i} de ${pageCount}`, doc.internal.pageSize.width / 2, doc.internal.pageSize.height - 15, { align: 'center' });
        doc.text(`Gerado em ${new Date().toLocaleDateString('pt-BR')} as ${new Date().toLocaleTimeString('pt-BR')}`, doc.internal.pageSize.width - 150, doc.internal.pageSize.height - 15);
    }

    doc.save(`relatorio_mensal_${year}-${pad(month + 1)}.pdf`);
}
</script>
</body>
</html>