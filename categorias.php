<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Categorias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-action {
            padding: 5px 10px;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="bi bi-folder-fill"></i> Gerenciar Categorias</h1>
                    <p class="mb-0">Cadastre e edite as categorias de produção</p>
                </div>
                <a href="index.php" class="btn btn-light btn-lg">
                    <i class="bi bi-house-door"></i> Voltar
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0" id="formTitle">
                            <i class="bi bi-plus-circle"></i> Nova Categoria
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="categoriaForm">
                            <input type="hidden" id="categoriaId">
                            
                            <div class="mb-3">
                                <label class="form-label">Código *</label>
                                <input type="text" class="form-control" id="codigo" 
                                       placeholder="Ex: 001" required maxlength="10">
                                <small class="text-muted">Identificador único da categoria</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nome *</label>
                                <input type="text" class="form-control" id="nome" 
                                       placeholder="Ex: FRONHA" required>
                                <small class="text-muted">Descrição da categoria</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Salvar
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">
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
                            <i class="bi bi-list-ul"></i> Categorias Cadastradas
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-custom">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Nome</th>
                                        <th class="text-center">Itens</th>
                                        <th class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelaCategorias">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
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
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirmar Exclusão</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir esta categoria?</p>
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
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

        async function loadCategorias() {
            const response = await fetch('api.php?action=getCategorias');
            const data = await response.json();
            
            const tbody = document.getElementById('tabelaCategorias');
            tbody.innerHTML = '';
            
            if (data.success && data.data.length > 0) {
                for (const cat of data.data) {
                    // Contar subitens
                    const countResp = await fetch(`api.php?action=getSubitens&categoria_id=${cat.id}`);
                    const countData = await countResp.json();
                    const qtdItens = countData.success ? countData.data.length : 0;
                    
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><strong>${cat.codigo}</strong></td>
                        <td>${cat.nome}</td>
                        <td class="text-center">
                            <span class="badge bg-info">${qtdItens} itens</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning btn-action" 
                                    onclick="editarCategoria(${cat.id}, '${cat.codigo}', '${cat.nome}')">
                                <i class="bi bi-pencil"></i> Editar
                            </button>
                            <button class="btn btn-sm btn-danger btn-action" 
                                    onclick="excluirCategoria(${cat.id})">
                                <i class="bi bi-trash"></i> Excluir
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                }
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3"></i>
                            <p class="mt-2">Nenhuma categoria cadastrada</p>
                        </td>
                    </tr>
                `;
            }
        }

        document.getElementById('categoriaForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const id = document.getElementById('categoriaId').value;
            const codigo = document.getElementById('codigo').value;
            const nome = document.getElementById('nome').value;
            
            const formData = new FormData();
            formData.append('action', id ? 'updateCategoria' : 'addCategoria');
            if (id) formData.append('id', id);
            formData.append('codigo', codigo);
            formData.append('nome', nome);
            
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                resetForm();
                loadCategorias();
            } else {
                alert('Erro: ' + data.message);
            }
        });

        function editarCategoria(id, codigo, nome) {
            document.getElementById('categoriaId').value = id;
            document.getElementById('codigo').value = codigo;
            document.getElementById('nome').value = nome;
            document.getElementById('formTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Categoria';
            document.getElementById('codigo').focus();
        }

        function excluirCategoria(id) {
            deleteId = id;
            deleteModal.show();
        }

        async function confirmarExclusao() {
            const formData = new FormData();
            formData.append('action', 'deleteCategoria');
            formData.append('id', deleteId);
            
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                loadCategorias();
            } else {
                alert('Erro: ' + data.message);
            }
            
            deleteModal.hide();
            deleteId = null;
        }

        function resetForm() {
            document.getElementById('categoriaForm').reset();
            document.getElementById('categoriaId').value = '';
            document.getElementById('formTitle').innerHTML = '<i class="bi bi-plus-circle"></i> Nova Categoria';
        }

        document.addEventListener('DOMContentLoaded', loadCategorias);
    </script>
</body>
</html>