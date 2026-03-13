<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Subitens e Metas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .page-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .table-custom thead {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        .progress-custom {
            height: 20px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .category-filter {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid px-4 py-4">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="bi bi-list-task"></i> Gerenciar Subitens e Metas</h1>
                    <p class="mb-0">Cadastre itens de produção e defina metas</p>
                </div>
                <a href="index.php" class="btn btn-light btn-lg">
                    <i class="bi bi-house-door"></i> Voltar
                </a>
            </div>
        </div>

        <!-- Filtro de Categoria -->
        <div class="category-filter">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <label class="form-label"><strong>Filtrar por Categoria:</strong></label>
                    <select class="form-select" id="categoriaFiltro" onchange="loadSubitens()">
                        <option value="">Todas as Categorias</option>
                    </select>
                </div>
                <div class="col-md-8 text-end">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="# subitemModal" onclick="resetFormModal()">
                        <i class="bi bi-plus-circle"></i> Novo Subitem
                    </button>
                </div>
            </div>
        </div>

        <!-- Lista de Subitens -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-check"></i> Subitens Cadastrados
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom">
                        <thead>
                            <tr>
                                <th>Cat.</th>
                                <th>Descrição</th>
                                <th class="text-center">Meta</th>
                                <th class="text-center">Produzido</th>
                                <th style="min-width: 200px;">Progresso</th>
                                <th class="text-center">%</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="tabelaSubitens">
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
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

    <!-- Modal de Subitem -->
    <div class="modal fade" id="subitemModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalTitle">
                        <i class="bi bi-plus-circle"></i> Novo Subitem
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="subitemForm">
                        <input type="hidden" id="subitemId">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Categoria *</label>
                                <select class="form-select" id="categoriaId" required>
                                    <option value="">Selecione...</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Meta (Quantidade) *</label>
                                <input type="number" class="form-control" id="meta" 
                                       placeholder="Ex: 100" required min="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descrição do Item *</label>
                            <textarea class="form-control" id="descricao" rows="3" 
                                      placeholder="Ex: Fechar fronha saco com 1 emenda" required></textarea>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Dica:</strong> Seja específico na descrição para facilitar o registro das revisões.
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" onclick="salvarSubitem()">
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
                    <p>Tem certeza que deseja excluir este subitem?</p>
                    <p class="text-danger"><strong>Esta ação não pode ser desfeita!</strong></p>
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
        let deleteId = null;
        const subitemModal = new bootstrap.Modal(document.getElementById('subitemModal'));
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

        async function loadCategorias() {
            const response = await fetch('api.php?action=getCategorias');
            const data = await response.json();
            
            if (data.success) {
                const selectFiltro = document.getElementById('categoriaFiltro');
                const selectForm = document.getElementById('categoriaId');
                
                selectFiltro.innerHTML = '<option value="">Todas as Categorias</option>';
                selectForm.innerHTML = '<option value="">Selecione...</option>';
                
                data.data.forEach(cat => {
                    const opt1 = new Option(`${cat.codigo} - ${cat.nome}`, cat.id);
                    const opt2 = new Option(`${cat.codigo} - ${cat.nome}`, cat.id);
                    selectFiltro.add(opt1);
                    selectForm.add(opt2);
                });
            }
        }

        async function loadSubitens() {
            const categoriaId = document.getElementById('categoriaFiltro').value;
            const url = categoriaId 
                ? `api.php?action=getSubitens&categoria_id=${categoriaId}`
                : 'api.php?action=getSubitens';
            
            const response = await fetch(url);
            const data = await response.json();
            
            const tbody = document.getElementById('tabelaSubitens');
            tbody.innerHTML = '';
            
            if (data.success && data.data.length > 0) {
                data.data.forEach(item => {
                    const statusClass = item.percentual >= 100 ? 'success' : 
                                       item.percentual >= 80 ? 'warning' : 
                                       item.percentual >= 50 ? 'info' : 'danger';
                    
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>
                            <span class="badge bg-primary">${item.categoria_codigo}</span>
                        </td>
                        <td>${item.descricao}</td>
                        <td class="text-center"><strong>${formatNumber(item.meta)}</strong></td>
                        <td class="text-center text-success"><strong>${formatNumber(item.produzido)}</strong></td>
                        <td>
                            <div class="progress progress-custom">
                                <div class="progress-bar bg-${statusClass}" 
                                     style="width: ${Math.min(item.percentual, 100)}%">
                                    ${item.percentual}%
                                </div>
                            </div>
                        </td>
                        <td class="text-center"><strong>${item.percentual}%</strong></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning" 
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
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3"></i>
                            <p class="mt-2">Nenhum subitem cadastrado</p>
                        </td>
                    </tr>
                `;
            }
        }

        async function salvarSubitem() {
            const id = document.getElementById('subitemId').value;
            const categoriaId = document.getElementById('categoriaId').value;
            const descricao = document.getElementById('descricao').value;
            const meta = document.getElementById('meta').value;
            
            if (!categoriaId || !descricao || !meta) {
                alert('Preencha todos os campos obrigatórios!');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', id ? 'updateSubitem' : 'addSubitem');
            if (id) formData.append('id', id);
            formData.append('categoria_id', categoriaId);
            formData.append('descricao', descricao);
            formData.append('meta', meta);
            
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                subitemModal.hide();
                resetFormModal();
                loadSubitens();
            } else {
                alert('Erro: ' + data.message);
            }
        }

        function editarSubitem(item) {
            document.getElementById('subitemId').value = item.id;
            document.getElementById('categoriaId').value = item.categoria_id;
            document.getElementById('descricao').value = item.descricao;
            document.getElementById('meta').value = item.meta;
            document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Subitem';
            subitemModal.show();
        }

        function excluirSubitem(id) {
            deleteId = id;
            deleteModal.show();
        }

        async function confirmarExclusao() {
            const formData = new FormData();
            formData.append('action', 'deleteSubitem');
            formData.append('id', deleteId);
            
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                loadSubitens();
            } else {
                alert('Erro: ' + data.message);
            }
            
            deleteModal.hide();
            deleteId = null;
        }

        function resetFormModal() {
            document.getElementById('subitemForm').reset();
            document.getElementById('subitemId').value = '';
            document.getElementById('modalTitle').innerHTML = '<i class="bi bi-plus-circle"></i> Novo Subitem';
        }

        function formatNumber(num) {
            return new Intl.NumberFormat('pt-BR').format(num);
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadCategorias();
            loadSubitens();
        });
    </script>
</body>
</html>