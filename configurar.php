<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .page-header {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .nav-tabs .nav-link {
            border-radius: 10px 10px 0 0;
            font-weight: 600;
        }
        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: white;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container-fluid px-4 py-4">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="bi bi-gear-fill"></i> Configurar Sistema</h1>
                    <p class="mb-0">Gerencie Categorias, Itens e Metas por Hora</p>
                </div>
                <a href="index.php" class="btn btn-light btn-lg">
                    <i class="bi bi-house-door"></i> Voltar
                </a>
            </div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4" id="configTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="categorias-tab" data-bs-toggle="tab" 
                        data-bs-target="#categorias" type="button">
                    <i class="bi bi-folder"></i> Categorias
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="subitens-tab" data-bs-toggle="tab" 
                        data-bs-target="#subitens" type="button">
                    <i class="bi bi-list-task"></i> Itens e Metas
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="configTabContent">
            <!-- TAB 1: CATEGORIAS -->
            <div class="tab-pane fade show active" id="categorias">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-warning text-white">
                                <h5 class="mb-0" id="catFormTitle">
                                    <i class="bi bi-plus-circle"></i> Nova Categoria
                                </h5>
                            </div>
                            <div class="card-body">
                                <form id="categoriaForm">
                                    <input type="hidden" id="categoriaId">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Código *</label>
                                        <input type="text" class="form-control" id="catCodigo" 
                                               placeholder="Ex: 001" required maxlength="10">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nome *</label>
                                        <input type="text" class="form-control" id="catNome" 
                                               placeholder="Ex: FRONHA" required>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-warning">
                                            <i class="bi bi-save"></i> Salvar Categoria
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="resetCatForm()">
                                            <i class="bi bi-x-circle"></i> Cancelar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-folder-fill"></i> Categorias Cadastradas
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-warning">
                                            <tr>
                                                <th>Código</th>
                                                <th>Nome</th>
                                                <th class="text-center">Itens</th>
                                                <th class="text-center">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tabelaCategorias">
                                            <tr>
                                                <td colspan="4" class="text-center py-4">Carregando...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: SUBITENS -->
            <div class="tab-pane fade" id="subitens">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label"><strong>Filtrar por Categoria:</strong></label>
                        <select class="form-select" id="subitemCatFiltro" onchange="loadSubitens()">
                            <option value="">Todas</option>
                        </select>
                    </div>
                    <div class="col-md-6 text-end d-flex align-items-end">
                        <button class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#subitemModal" onclick="resetSubitemModal()">
                            <i class="bi bi-plus-circle"></i> Novo Item
                        </button>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="bi bi-list-check"></i> Itens e Metas por Hora
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-warning">
                                    <tr>
                                        <th>Cat.</th>
                                        <th>Descrição do Item</th>
                                        <th class="text-center">Meta/Hora</th>
                                        <th class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelaSubitens">
                                    <tr>
                                        <td colspan="4" class="text-center py-4">Carregando...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Subitem -->
    <div class="modal fade" id="subitemModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="subitemModalTitle">
                        <i class="bi bi-plus-circle"></i> Novo Item
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="subitemForm">
                        <input type="hidden" id="subitemId">
                        
                        <div class="mb-3">
                            <label class="form-label">Categoria *</label>
                            <select class="form-select" id="subitemCat" required>
                                <option value="">Selecione...</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descrição do Item *</label>
                            <textarea class="form-control" id="subitemDesc" rows="2" 
                                      placeholder="Ex: Fechar fronha saco com 1 emenda" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Meta POR HORA *</label>
                                <input type="number" class="form-control" id="subitemMetaHora" 
                                       placeholder="Ex: 10" required min="0">
                                <small class="text-muted">Quantidade que deve ser produzida A CADA HORA</small>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            <strong>Meta por Hora:</strong> É a quantidade que TODA A EQUIPE deve produzir a cada hora.
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-warning" onclick="salvarSubitem()">
                        <i class="bi bi-save"></i> Salvar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação - Categoria -->
    <div class="modal fade" id="deleteCategoriaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle"></i> Confirmar Exclusão
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Tem certeza que deseja excluir esta categoria?</strong></p>
                    <p class="text-danger">
                        <i class="bi bi-info-circle"></i> 
                        Só é possível excluir se não houver itens vinculados.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" onclick="confirmarExclusaoCategoria()">
                        <i class="bi bi-trash"></i> Sim, Excluir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação - Subitem -->
    <div class="modal fade" id="deleteSubitemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle"></i> Confirmar Exclusão
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Tem certeza que deseja excluir este item?</strong></p>
                    <p class="text-danger">
                        <i class="bi bi-info-circle"></i> 
                        Só é possível excluir se não houver revisões vinculadas.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" onclick="confirmarExclusaoSubitem()">
                        <i class="bi bi-trash"></i> Sim, Excluir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const subitemModal = new bootstrap.Modal(document.getElementById('subitemModal'));
        const deleteCategoriaModal = new bootstrap.Modal(document.getElementById('deleteCategoriaModal'));
        const deleteSubitemModal = new bootstrap.Modal(document.getElementById('deleteSubitemModal'));
        
        let deleteIdCategoria = null;
        let deleteIdSubitem = null;

        // ===== CATEGORIAS =====
        async function loadCategorias() {
            const response = await fetch('api.php?action=getCategorias');
            const data = await response.json();
            
            const tbody = document.getElementById('tabelaCategorias');
            const selectFiltro = document.getElementById('subitemCatFiltro');
            const selectForm = document.getElementById('subitemCat');
            
            tbody.innerHTML = '';
            selectFiltro.innerHTML = '<option value="">Todas</option>';
            selectForm.innerHTML = '<option value="">Selecione...</option>';
            
            if (data.success && data.data.length > 0) {
                for (const cat of data.data) {
                    // Contar itens
                    const countResp = await fetch(`api.php?action=getSubitens&categoria_id=${cat.id}`);
                    const countData = await countResp.json();
                    const qtd = countData.success ? countData.data.length : 0;
                    
                    // Tabela
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><strong>${cat.codigo}</strong></td>
                        <td>${cat.nome}</td>
                        <td class="text-center"><span class="badge bg-info">${qtd}</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning me-1" 
                                    onclick="editarCategoria(${cat.id}, '${cat.codigo}', '${cat.nome}')">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" 
                                    onclick="excluirCategoria(${cat.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                    
                    // Selects
                    selectFiltro.add(new Option(`${cat.codigo} - ${cat.nome}`, cat.id));
                    selectForm.add(new Option(`${cat.codigo} - ${cat.nome}`, cat.id));
                }
            } else {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Nenhuma categoria</td></tr>';
            }
        }

        document.getElementById('categoriaForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const id = document.getElementById('categoriaId').value;
            const codigo = document.getElementById('catCodigo').value;
            const nome = document.getElementById('catNome').value;
            
            const formData = new FormData();
            formData.append('action', id ? 'updateCategoria' : 'addCategoria');
            if (id) formData.append('id', id);
            formData.append('codigo', codigo);
            formData.append('nome', nome);
            
            const response = await fetch('api.php', { method: 'POST', body: formData });
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                resetCatForm();
                loadCategorias();
            } else {
                alert('Erro: ' + data.message);
            }
        });

        function editarCategoria(id, codigo, nome) {
            document.getElementById('categoriaId').value = id;
            document.getElementById('catCodigo').value = codigo;
            document.getElementById('catNome').value = nome;
            document.getElementById('catFormTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Categoria';
        }

        function excluirCategoria(id) {
            deleteIdCategoria = id;
            deleteCategoriaModal.show();
        }

        async function confirmarExclusaoCategoria() {
            const formData = new FormData();
            formData.append('action', 'deleteCategoria');
            formData.append('id', deleteIdCategoria);
            
            const response = await fetch('api.php', { method: 'POST', body: formData });
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                loadCategorias();
                loadSubitens(); // Atualizar subitens também
            } else {
                alert('Erro: ' + data.message);
            }
            
            deleteCategoriaModal.hide();
            deleteIdCategoria = null;
        }

        function resetCatForm() {
            document.getElementById('categoriaForm').reset();
            document.getElementById('categoriaId').value = '';
            document.getElementById('catFormTitle').innerHTML = '<i class="bi bi-plus-circle"></i> Nova Categoria';
        }

        // ===== SUBITENS =====
        async function loadSubitens() {
            const catId = document.getElementById('subitemCatFiltro').value;
            const url = catId ? `api.php?action=getSubitens&categoria_id=${catId}` : 'api.php?action=getSubitens';
            
            const response = await fetch(url);
            const data = await response.json();
            
            const tbody = document.getElementById('tabelaSubitens');
            tbody.innerHTML = '';
            
            if (data.success && data.data.length > 0) {
                data.data.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><span class="badge bg-primary">${item.categoria_codigo}</span></td>
                        <td>${item.descricao}</td>
                        <td class="text-center"><strong class="text-success">${item.meta_por_hora || 0}/hora</strong></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning me-1" 
                                    onclick='editarSubitem(${JSON.stringify(item)})'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" 
                                    onclick="excluirSubitem(${item.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Nenhum item</td></tr>';
            }
        }

        async function salvarSubitem() {
            const id = document.getElementById('subitemId').value;
            const catId = document.getElementById('subitemCat').value;
            const desc = document.getElementById('subitemDesc').value;
            const metaHora = document.getElementById('subitemMetaHora').value;
            
            if (!catId || !desc || !metaHora) {
                alert('Preencha todos os campos!');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', id ? 'updateSubitem' : 'addSubitem');
            if (id) formData.append('id', id);
            formData.append('categoria_id', catId);
            formData.append('descricao', desc);
            formData.append('meta_por_hora', metaHora);
            
            const response = await fetch('api.php', { method: 'POST', body: formData });
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                subitemModal.hide();
                resetSubitemModal();
                loadSubitens();
            } else {
                alert('Erro: ' + data.message);
            }
        }

        function editarSubitem(item) {
            document.getElementById('subitemId').value = item.id;
            document.getElementById('subitemCat').value = item.categoria_id;
            document.getElementById('subitemDesc').value = item.descricao;
            document.getElementById('subitemMetaHora').value = item.meta_por_hora || 0;
            document.getElementById('subitemModalTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Item';
            subitemModal.show();
        }

        function excluirSubitem(id) {
            deleteIdSubitem = id;
            deleteSubitemModal.show();
        }

        async function confirmarExclusaoSubitem() {
            const formData = new FormData();
            formData.append('action', 'deleteSubitem');
            formData.append('id', deleteIdSubitem);
            
            const response = await fetch('api.php', { method: 'POST', body: formData });
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                loadSubitens();
            } else {
                alert('Erro: ' + data.message);
            }
            
            deleteSubitemModal.hide();
            deleteIdSubitem = null;
        }

        function resetSubitemModal() {
            document.getElementById('subitemForm').reset();
            document.getElementById('subitemId').value = '';
            document.getElementById('subitemModalTitle').innerHTML = '<i class="bi bi-plus-circle"></i> Novo Item';
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadCategorias();
            loadSubitens();
        });
    </script>
</body>
</html>