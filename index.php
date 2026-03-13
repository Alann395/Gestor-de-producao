<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Controle de Produção</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* LOGO NO CANTO SUPERIOR DIREITO */
        .logo-container {
            position: fixed; /* mude de 'right' para 'left' */
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: white;
            border-radius: 50%;
            padding: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }
        
        .logo-container:hover {
            transform: scale(1.1) rotate(5deg);
        }
        
        .logo-img {
            width: 80px; /* aumente aqui tamanho */
            height: 80px; /* aumente aqui tamanho */
            border-radius: 50%; /* Cor da borda */
            object-fit: cover;
            border: 3px solid #667eea;
        }
        
        /* Responsivo para mobile */
        @media (max-width: 768px) {
            .logo-container {
                top: 10px;
                right: 10px;
            }
            .logo-img {
                width: 60px;
                height: 60px;
            }
        }
        
        .clock-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            text-align: center;
        }
        .clock-time {
            font-size: 4rem;
            font-weight: bold;
            color: #667eea;
            font-family: 'Courier New', monospace;
        }
        .clock-date {
            font-size: 1.3rem;
            color: #6c757d;
            margin-bottom: 10px;
        }
        .hour-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 30px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 15px;
        }
        .stats-card-hour {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            margin-bottom: 20px;
            position: relative;
        }
        .stat-value-hour {
            font-size: 2.8rem;
            font-weight: bold;
            margin: 10px 0;
        }
        .stat-label-hour {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #6c757d;
            font-weight: 600;
        }
        .menu-card-hour {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .menu-card-hour:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        .menu-card-hour i {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        .filter-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
</head>
<body>
    <!-- LOGO DA EMPRESA -->
    <div class="logo-container">
        <img src="novo.jpg" 
             alt="Logo da Empresa" 
             class="logo-img"
             title="Nossa Empresa">
    </div>

    <div class="container py-4">
        <!-- Relógio -->
        <div class="clock-container">
            <div class="clock-date" id="currentDate"></div>
            <div class="clock-time" id="currentTime">00:00:00</div>
            <div class="hour-badge">
                <i class="bi bi-clock-history"></i> HORA ATUAL: <span id="currentHour">00h</span>
            </div>
        </div>

        <!-- Filtro de Categoria -->
        <div class="filter-card">
            <h5 class="mb-3"><i class="bi bi-funnel-fill"></i> Filtrar por Categoria</h5>
            <div class="row align-items-center">
                <div class="col-md-10">
                    <select class="form-select form-select-lg" id="categoriaFiltro" onchange="loadLastHourData()">
                        <option value="">TODAS AS CATEGORIAS</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary btn-lg w-100" onclick="loadLastHourData()">
                        <i class="bi bi-arrow-clockwise"></i> Atualizar
                    </button>
                </div>
            </div>
        </div>

        <!-- Título -->
        <h2 class="text-white mb-4">
            <i class="bi bi-graph-up-arrow"></i> RELATÓRIO DA ÚLTIMA HORA
            <small class="pulse" style="font-size: 1rem;">● AO VIVO</small>
        </h2>
        
        <!-- Cards de Estatísticas -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stats-card-hour" style="border-left: 5px solid #ffc107;">
                    <div class="stat-label-hour">Meta da Hora</div>
                    <div class="stat-value-hour text-warning" id="metaHora">0</div>
                    <small class="text-muted">unidades/hora</small>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stats-card-hour" style="border-left: 5px solid #28a745;">
                    <div class="stat-label-hour">Produzido</div>
                    <div class="stat-value-hour text-success" id="produzidoHora">0</div>
                    <small class="text-muted">última hora</small>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stats-card-hour" style="border-left: 5px solid #17a2b8;">
                    <div class="stat-label-hour">Atingido</div>
                    <div class="stat-value-hour text-info" id="percentualHora">0%</div>
                    <small class="text-muted">da meta/hora</small>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stats-card-hour" style="border-left: 5px solid #6f42c1;">
                    <div class="stat-label-hour">Funcionários Ativos</div>
                    <div class="stat-value-hour" style="color: #6f42c1;" id="funcionariosAtivos">0</div>
                    <small class="text-muted">hoje</small>
                </div>
            </div>
        </div>

        <!-- Menu de Navegação -->
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="menu-card-hour" onclick="window.location.href='funcionarios.php'">
                    <i class="bi bi-person-badge text-success"></i>
                    <h5>Funcionários</h5>
                    <p class="text-muted mb-0">Cadastrar e gerenciar</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="menu-card-hour" onclick="window.location.href='revisoes.php'">
                    <i class="bi bi-clipboard-check text-info"></i>
                    <h5>Registrar</h5>
                    <p class="text-muted mb-0">Produção por hora</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="menu-card-hour" onclick="window.location.href='dashboard.php'">
                    <i class="bi bi-graph-up text-danger"></i>
                    <h5>Dashboard</h5>
                    <p class="text-muted mb-0">Análise completa</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="menu-card-hour" onclick="window.location.href='configurar.php'">
                    <i class="bi bi-gear-fill text-warning"></i>
                    <h5>Configurar</h5>
                    <p class="text-muted mb-0">Categorias e Metas</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Atualizar relógio
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('currentTime').textContent = `${hours}:${minutes}:${seconds}`;
            document.getElementById('currentHour').textContent = `${hours}h`;
            
            const days = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
            const months = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 
                           'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
            const dateStr = `${days[now.getDay()]}, ${now.getDate()} de ${months[now.getMonth()]} de ${now.getFullYear()}`;
            document.getElementById('currentDate').textContent = dateStr;
        }
        
        // Carregar categorias
        async function loadCategorias() {
            try {
                const response = await fetch('api.php?action=getCategorias');
                const data = await response.json();
                if (data.success && data.data) {
                    const select = document.getElementById('categoriaFiltro');
                    select.innerHTML = '<option value="">TODAS AS CATEGORIAS</option>';
                    data.data.forEach(cat => {
                        const opt = new Option(`${cat.codigo} - ${cat.nome}`, cat.id);
                        select.add(opt);
                    });
                }
            } catch (error) {
                console.error('Erro ao carregar categorias:', error);
            }
        }
        
        // Carregar dados da última hora
        async function loadLastHourData() {
            try {
                const now = new Date();
                const horaAtual = now.getHours();
                const catId = document.getElementById('categoriaFiltro').value;
                
                const params = new URLSearchParams({
                    action: 'getLastHourStats',
                    hora: horaAtual
                });
                if (catId) params.append('categoria_id', catId);
                
                const response = await fetch(`api.php?${params}`);
                const data = await response.json();
                
                if (data.success && data.data) {
                    const metaHora = parseInt(data.data.meta_hora) || 0;
                    const produzidoHora = parseInt(data.data.produzido_hora) || 0;
                    const funcAtivos = parseInt(data.data.funcionarios_ativos) || 0;
                    
                    document.getElementById('metaHora').textContent = formatNumber(metaHora);
                    document.getElementById('produzidoHora').textContent = formatNumber(produzidoHora);
                    document.getElementById('funcionariosAtivos').textContent = funcAtivos;
                    
                    const percentual = metaHora > 0 ? Math.round((produzidoHora / metaHora) * 100) : 0;
                    document.getElementById('percentualHora').textContent = percentual + '%';
                }
            } catch (error) {
                console.error('Erro ao carregar dados:', error);
            }
        }
        
        function formatNumber(num) {
            return new Intl.NumberFormat('pt-BR').format(num);
        }
        
        // Inicializar
        updateClock();
        setInterval(updateClock, 1000);
        loadCategorias();
        loadLastHourData();
        setInterval(loadLastHourData, 60000);
    </script>
</body>
</html>