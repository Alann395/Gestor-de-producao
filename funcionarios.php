<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Funcionários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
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
        .turno-badge {
            font-size: 0.85rem;
            padding: 5px 12px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="bi bi-people-fill"></i> Gerenciar Funcionários</h1>
                    <p class="mb-0">Cadastre os funcionários da produção</p>
                </div>
                <a href="index.php" class="btn btn-light btn-lg">
                    <i class="bi bi-house-door"></i> Voltar
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0" id="formTitle">
                            <i class="bi bi-plus-circle"></i> Novo Funcionário
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="funcionarioForm">
                            <input type="hidden" id="funcionarioId">
                            
                            <div class="mb-3">
                                <label class="form-label">Nome Completo *</label>
                                <input type="text" class="form-control" id="nome" 
                                       placeholder="Ex: João da Silva" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Matrícula *</label>
                                <input type="text" class="form-control" id="matricula" 
                                       placeholder="Ex: FUNC001" required maxlength="20">
                                <small class="text-muted">Código único do funcionário</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Turno de Trabalho *</label>
                                <select class="form-select" id="turno" required>
                                    <option value="DIURNO">☀️ 1º Turno</option>
                                    <option value="NOTURNO">🌙 2º Turno</option>
                                </select>
                                <small class="text-muted">Usado para diferenciar no relatório PDF</small>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i>
                                <strong>Turno:</strong> Funcionários do 2º turno aparecerão destacados no relatório mensal.
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success">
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
                            <i class="bi bi-list-ul"></i> Funcionários Cadastrados
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-success">
                                    <tr>
                                        <th>Matrícula</th>
                                        <th>Nome</th>
                                        <th class="text-center">Turno</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelaFuncionarios">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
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

    <!-- Modal de Exclusão -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirmar Exclusão</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir este funcionário?</p>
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

        async function loadFuncionarios() {
            const response = await fetch('api.php?action=getFuncionarios');
            const data = await response.json();
            
            const tbody = document.getElementById('tabelaFuncionarios');
            tbody.innerHTML = '';
            
            if (data.success && data.data.length > 0) {
                data.data.forEach(func => {
                    const statusBadge = func.ativo == 1 
                        ? '<span class="badge bg-success">Ativo</span>'
                        : '<span class="badge bg-secondary">Inativo</span>';
                    
                    const turno = func.turno || 'DIURNO';
                    const turnoBadge = turno === 'NOTURNO' 
                        ? '<span class="badge bg-dark turno-badge">🌙 2º Turno</span>'
                        : '<span class="badge bg-warning turno-badge">☀️ 1º Turno</span>';
                    
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><strong>${func.matricula}</strong></td>
                        <td>${func.nome}</td>
                        <td class="text-center">${turnoBadge}</td>
                        <td class="text-center">${statusBadge}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning" 
                                    onclick="editarFuncionario(${func.id}, '${func.nome}', '${func.matricula}', '${turno}')">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" 
                                    onclick="excluirFuncionario(${func.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3"></i>
                            <p class="mt-2">Nenhum funcionário cadastrado</p>
                        </td>
                    </tr>
                `;
            }
        }

        document.getElementById('funcionarioForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const id = document.getElementById('funcionarioId').value;
            const nome = document.getElementById('nome').value;
            const matricula = document.getElementById('matricula').value;
            const turno = document.getElementById('turno').value;
            
            const formData = new FormData();
            formData.append('action', id ? 'updateFuncionario' : 'addFuncionario');
            if (id) formData.append('id', id);
            formData.append('nome', nome);
            formData.append('matricula', matricula);
            formData.append('turno', turno);
            
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                resetForm();
                loadFuncionarios();
            } else {
                alert('Erro: ' + data.message);
            }
        });

        function editarFuncionario(id, nome, matricula, turno) {
            document.getElementById('funcionarioId').value = id;
            document.getElementById('nome').value = nome;
            document.getElementById('matricula').value = matricula;
            document.getElementById('turno').value = turno || 'DIURNO';
            document.getElementById('formTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Funcionário';
            document.getElementById('nome').focus();
        }

        function excluirFuncionario(id) {
            deleteId = id;
            deleteModal.show();
        }

        async function confirmarExclusao() {
            const formData = new FormData();
            formData.append('action', 'deleteFuncionario');
            formData.append('id', deleteId);
            
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                loadFuncionarios();
            } else {
                alert('Erro: ' + data.message);
            }
            
            deleteModal.hide();
            deleteId = null;
        }

        function resetForm() {
            document.getElementById('funcionarioForm').reset();
            document.getElementById('funcionarioId').value = '';
            document.getElementById('turno').value = 'DIURNO';
            document.getElementById('formTitle').innerHTML = '<i class="bi bi-plus-circle"></i> Novo Funcionário';
        }

        document.addEventListener('DOMContentLoaded', loadFuncionarios);
    </script>
</body>
</html>