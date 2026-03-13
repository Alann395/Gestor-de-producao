<?php
// api.php - API ATUALIZADA com suporte a horas_trabalhadas
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$db = Database::getInstance()->getConnection();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        // ========== FUNCIONÁRIOS ==========
        case 'getFuncionarios':
            $stmt = $db->query("SELECT * FROM funcionarios WHERE ativo = 1 ORDER BY nome");
            $funcionarios = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $funcionarios]);
            break;
        
        case 'addFuncionario':
            $nome = $_POST['nome'];
            $matricula = $_POST['matricula'];
            $turno = $_POST['turno'] ?? 'DIURNO';
            $stmt = $db->prepare("INSERT INTO funcionarios (nome, matricula, turno) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $matricula, $turno]);
            echo json_encode(['success' => true, 'message' => 'Funcionário adicionado com sucesso!']);
            break;

        case 'updateFuncionario':
            $id = $_POST['id'];
            $nome = $_POST['nome'];
            $matricula = $_POST['matricula'];
            $turno = $_POST['turno'] ?? 'DIURNO';
            $stmt = $db->prepare("UPDATE funcionarios SET nome = ?, matricula = ?, turno = ? WHERE id = ?");
            $stmt->execute([$nome, $matricula, $turno, $id]);
            echo json_encode(['success' => true, 'message' => 'Funcionário atualizado com sucesso!']);
            break;
        
        case 'deleteFuncionario':
            $id = $_POST['id'];
            $stmt = $db->prepare("SELECT COUNT(*) as total FROM revisoes WHERE funcionario_id = ?");
            $stmt->execute([$id]);
            $count = $stmt->fetch()['total'];
            
            if ($count > 0) {
                echo json_encode(['success' => false, 'message' => 'Não é possível excluir. Funcionário possui registros.']);
            } else {
                $stmt = $db->prepare("DELETE FROM funcionarios WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'message' => 'Funcionário excluído com sucesso!']);
            }
            break;
        
        // ========== DADOS DA ÚLTIMA HORA ==========
        case 'getLastHourStats':
            $hora_atual = isset($_GET['hora']) ? intval($_GET['hora']) : intval(date('H'));
            $data_hoje = date('Y-m-d');
            $categoria_id = isset($_GET['categoria_id']) ? intval($_GET['categoria_id']) : null;
            
            $sql = "SELECT COALESCE(SUM(meta_por_hora), 0) as total FROM subitens WHERE ativo = 1";
            if ($categoria_id) $sql .= " AND categoria_id = $categoria_id";
            $stmt = $db->query($sql);
            $meta_hora = intval($stmt->fetch()['total'] ?? 0);
            
            $hora_anterior = $hora_atual > 0 ? $hora_atual - 1 : 23;
            $data_busca = $hora_atual > 0 ? $data_hoje : date('Y-m-d', strtotime('-1 day'));
            $hora_str = str_pad($hora_anterior, 2, '0', STR_PAD_LEFT);
            
            $sql = "SELECT COALESCE(SUM(r.quantidade), 0) as total 
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ? 
                    AND CAST(strftime('%H', r.hora_registro) AS INTEGER) = ?
                    AND r.hora_registro IS NOT NULL";
            $params = [$data_busca, $hora_anterior];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $produzido_hora = intval($stmt->fetch()['total'] ?? 0);
            
            $sql = "SELECT COUNT(DISTINCT r.funcionario_id) as total 
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ? AND r.funcionario_id IS NOT NULL";
            $params = [$data_hoje];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $funcionarios_ativos = intval($stmt->fetch()['total'] ?? 0);
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'meta_hora' => $meta_hora,
                    'produzido_hora' => $produzido_hora,
                    'funcionarios_ativos' => $funcionarios_ativos,
                    'hora_referencia' => $hora_anterior
                ]
            ], JSON_NUMERIC_CHECK);
            break;
        
        // ========== ESTATÍSTICAS ==========
        case 'getQuickStats':
            $stats = ['categorias' => 0, 'subitens' => 0, 'meta_total' => 0, 'total_produzido' => 0];
            
            $stmt = $db->query("SELECT COUNT(*) as total FROM categorias WHERE ativo = 1");
            $stats['categorias'] = $stmt->fetch()['total'];
            
            $stmt = $db->query("SELECT COUNT(*) as total, SUM(meta) as meta_total FROM subitens WHERE ativo = 1");
            $result = $stmt->fetch();
            $stats['subitens'] = $result['total'];
            $stats['meta_total'] = $result['meta_total'] ?? 0;
            
            $stmt = $db->query("SELECT SUM(quantidade) as total FROM revisoes");
            $stats['total_produzido'] = $stmt->fetch()['total'] ?? 0;
            
            echo json_encode(['success' => true, 'data' => $stats]);
            break;
        
        // ========== CATEGORIAS ==========
        case 'getCategorias':
            $stmt = $db->query("SELECT * FROM categorias WHERE ativo = 1 ORDER BY codigo");
            $categorias = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $categorias]);
            break;
        
        case 'addCategoria':
            $codigo = $_POST['codigo'];
            $nome = $_POST['nome'];
            $stmt = $db->prepare("INSERT INTO categorias (codigo, nome) VALUES (?, ?)");
            $stmt->execute([$codigo, $nome]);
            echo json_encode(['success' => true, 'message' => 'Categoria adicionada com sucesso!']);
            break;
        
        case 'updateCategoria':
            $id = $_POST['id'];
            $codigo = $_POST['codigo'];
            $nome = $_POST['nome'];
            $stmt = $db->prepare("UPDATE categorias SET codigo = ?, nome = ? WHERE id = ?");
            $stmt->execute([$codigo, $nome, $id]);
            echo json_encode(['success' => true, 'message' => 'Categoria atualizada com sucesso!']);
            break;
        
        case 'deleteCategoria':
            $id = $_POST['id'];
            $stmt = $db->prepare("SELECT COUNT(*) as total FROM subitens WHERE categoria_id = ?");
            $stmt->execute([$id]);
            $count = $stmt->fetch()['total'];
            
            if ($count > 0) {
                echo json_encode(['success' => false, 'message' => 'Não é possível excluir. Categoria possui subitens.']);
            } else {
                $stmt = $db->prepare("DELETE FROM categorias WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'message' => 'Categoria excluída com sucesso!']);
            }
            break;
        
        // ========== SUBITENS ==========
        case 'getSubitens':
            $categoria_id = $_GET['categoria_id'] ?? null;
            
            $sql = "SELECT s.*, c.codigo as categoria_codigo, c.nome as categoria_nome 
                    FROM subitens s 
                    INNER JOIN categorias c ON s.categoria_id = c.id 
                    WHERE s.ativo = 1";
            $params = [];
            
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            
            $sql .= " ORDER BY c.codigo, s.ordem";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $subitens = $stmt->fetchAll();
            
            echo json_encode(['success' => true, 'data' => $subitens]);
            break;
        
        case 'addSubitem':
            $categoria_id = $_POST['categoria_id'];
            $ordem = $_POST['ordem'];
            $descricao = $_POST['descricao'];
            $meta = $_POST['meta'] ?? 0;
            $meta_por_hora = $_POST['meta_por_hora'] ?? 0;
            
            $stmt = $db->prepare("INSERT INTO subitens (categoria_id, ordem, descricao, meta, meta_por_hora) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$categoria_id, $ordem, $descricao, $meta, $meta_por_hora]);
            
            echo json_encode(['success' => true, 'message' => 'Subitem adicionado com sucesso!']);
            break;
        
        case 'updateSubitem':
            $id = $_POST['id'];
            $categoria_id = $_POST['categoria_id'];
            $ordem = $_POST['ordem'];
            $descricao = $_POST['descricao'];
            $meta = $_POST['meta'] ?? 0;
            $meta_por_hora = $_POST['meta_por_hora'] ?? 0;
            
            $stmt = $db->prepare("UPDATE subitens SET categoria_id = ?, ordem = ?, descricao = ?, meta = ?, meta_por_hora = ? WHERE id = ?");
            $stmt->execute([$categoria_id, $ordem, $descricao, $meta, $meta_por_hora, $id]);
            
            echo json_encode(['success' => true, 'message' => 'Subitem atualizado com sucesso!']);
            break;
        
        case 'deleteSubitem':
            $id = $_POST['id'];
            $stmt = $db->prepare("SELECT COUNT(*) as total FROM revisoes WHERE subitem_id = ?");
            $stmt->execute([$id]);
            $count = $stmt->fetch()['total'];
            
            if ($count > 0) {
                echo json_encode(['success' => false, 'message' => 'Não é possível excluir. Subitem possui revisões.']);
            } else {
                $stmt = $db->prepare("DELETE FROM subitens WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'message' => 'Subitem excluído com sucesso!']);
            }
            break;
        
        // ========== LIMPAR CATEGORIAS E SUBITENS ==========
        case 'limparCategoriasSubitens':
            try {
                $stmt = $db->prepare("DELETE FROM subitens");
                $stmt->execute();
                
                $stmt = $db->prepare("DELETE FROM categorias");
                $stmt->execute();
                
                echo json_encode([
                    'success' => true, 
                    'message' => 'Todas as categorias e subitens foram removidos. Funcionários e revisões foram mantidos.'
                ]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
            break;

        // ========== REVISÕES (⭐ ATUALIZADO) ==========
        case 'getRevisoes':
            $data_inicio = $_GET['data_inicio'] ?? null;
            $data_fim = $_GET['data_fim'] ?? null;
            $categoria_id = $_GET['categoria_id'] ?? null;
            $funcionario_id = $_GET['funcionario_id'] ?? null;
            
            $sql = "SELECT r.*, s.descricao as subitem_descricao, s.ordem, 
                           c.codigo as categoria_codigo, c.nome as categoria_nome,
                           f.nome as funcionario_nome, f.matricula as funcionario_matricula
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    INNER JOIN categorias c ON s.categoria_id = c.id
                    LEFT JOIN funcionarios f ON r.funcionario_id = f.id
                    WHERE 1=1";
            
            $params = [];
            if ($data_inicio && $data_inicio != '') {
                $sql .= " AND r.data_entrega >= ?";
                $params[] = $data_inicio;
            }
            if ($data_fim && $data_fim != '') {
                $sql .= " AND r.data_entrega <= ?";
                $params[] = $data_fim;
            }
            if ($categoria_id && $categoria_id != '') {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            if ($funcionario_id && $funcionario_id != '') {
                $sql .= " AND r.funcionario_id = ?";
                $params[] = $funcionario_id;
            }
            
            $sql .= " ORDER BY r.data_entrega DESC, r.hora_registro DESC";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $revisoes = $stmt->fetchAll();
            
            echo json_encode(['success' => true, 'data' => $revisoes]);
            break;
        
        case 'addRevisao':
            $subitem_id = $_POST['subitem_id'];
            $funcionario_id = !empty($_POST['funcionario_id']) ? $_POST['funcionario_id'] : null;
            $quantidade = $_POST['quantidade'];
            $data_entrega = $_POST['data_entrega'];
            $hora_registro = $_POST['hora_registro'] ?? date('H:i:s');
            $hora_inicio = $_POST['hora_inicio'] ?? null;  // ⭐ Mantido para compatibilidade
            $hora_fim = $_POST['hora_fim'] ?? null;  // ⭐ Mantido para compatibilidade
            $horas_trabalhadas = $_POST['horas_trabalhadas'] ?? null;  // ⭐ NOVO CAMPO PRINCIPAL
            $observacao = $_POST['observacao'] ?? '';
            
            $stmt = $db->prepare("INSERT INTO revisoes (subitem_id, funcionario_id, quantidade, data_entrega, hora_registro, hora_inicio, hora_fim, horas_trabalhadas, observacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$subitem_id, $funcionario_id, $quantidade, $data_entrega, $hora_registro, $hora_inicio, $hora_fim, $horas_trabalhadas, $observacao]);
            
            echo json_encode(['success' => true, 'message' => 'Revisão registrada com sucesso!']);
            break;
        
        case 'updateRevisao':
            $id = $_POST['id'];
            $funcionario_id = !empty($_POST['funcionario_id']) ? $_POST['funcionario_id'] : null;
            $quantidade = $_POST['quantidade'];
            $data_entrega = $_POST['data_entrega'];
            $hora_registro = $_POST['hora_registro'] ?? date('H:i:s');
            $hora_inicio = $_POST['hora_inicio'] ?? null;  // ⭐ Mantido para compatibilidade
            $hora_fim = $_POST['hora_fim'] ?? null;  // ⭐ Mantido para compatibilidade
            $horas_trabalhadas = $_POST['horas_trabalhadas'] ?? null;  // ⭐ NOVO CAMPO PRINCIPAL
            $observacao = $_POST['observacao'] ?? '';
            
            $stmt = $db->prepare("UPDATE revisoes SET funcionario_id = ?, quantidade = ?, data_entrega = ?, hora_registro = ?, hora_inicio = ?, hora_fim = ?, horas_trabalhadas = ?, observacao = ? WHERE id = ?");
            $stmt->execute([$funcionario_id, $quantidade, $data_entrega, $hora_registro, $hora_inicio, $hora_fim, $horas_trabalhadas, $observacao, $id]);
            
            echo json_encode(['success' => true, 'message' => 'Revisão atualizada com sucesso!']);
            break;
        
        case 'deleteRevisao':
            $id = $_POST['id'];
            $stmt = $db->prepare("DELETE FROM revisoes WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Revisão excluída com sucesso!']);
            break;
        
        // ========== DASHBOARD ==========
        case 'getDashboardData':
            $data_inicio = $_GET['data_inicio'] ?? date('Y-m-01');
            $data_fim = $_GET['data_fim'] ?? date('Y-m-d');
            $categoria_id = $_GET['categoria_id'] ?? null;
            
            // Performance por categoria
            $sql = "SELECT c.id, c.codigo, c.nome,
                           SUM(s.meta) as meta_total,
                           COALESCE((SELECT SUM(r.quantidade) FROM revisoes r 
                                    INNER JOIN subitens s2 ON r.subitem_id = s2.id 
                                    WHERE s2.categoria_id = c.id 
                                    AND r.data_entrega BETWEEN ? AND ?), 0) as produzido_total
                    FROM categorias c
                    LEFT JOIN subitens s ON c.id = s.categoria_id AND s.ativo = 1
                    WHERE c.ativo = 1";
            
            $params = [$data_inicio, $data_fim];
            if ($categoria_id) {
                $sql .= " AND c.id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY c.id, c.codigo, c.nome ORDER BY c.codigo";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $categorias = $stmt->fetchAll();
            
            foreach ($categorias as &$cat) {
                $cat['percentual'] = calcularPercentual($cat['produzido_total'], $cat['meta_total']);
            }
            
            // Subitens detalhados
            $sql = "SELECT s.id, s.descricao, s.meta, s.ordem,
                           c.codigo as categoria_codigo, c.nome as categoria_nome,
                           COALESCE(SUM(r.quantidade), 0) as produzido
                    FROM subitens s
                    INNER JOIN categorias c ON s.categoria_id = c.id
                    LEFT JOIN revisoes r ON s.id = r.subitem_id AND r.data_entrega BETWEEN ? AND ?
                    WHERE s.ativo = 1 AND c.ativo = 1";
            
            $params = [$data_inicio, $data_fim];
            if ($categoria_id) {
                $sql .= " AND c.id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY s.id ORDER BY c.codigo, s.ordem";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $subitens = $stmt->fetchAll();
            
            foreach ($subitens as &$sub) {
                $sub['percentual'] = calcularPercentual($sub['produzido'], $sub['meta']);
                $sub['status'] = getStatusColor($sub['percentual']);
            }
            
            // Produção por dia
            $sql = "SELECT DATE(r.data_entrega) as data, SUM(r.quantidade) as total
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega BETWEEN ? AND ?";
            $params = [$data_inicio, $data_fim];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY DATE(r.data_entrega) ORDER BY data";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $producao_diaria = $stmt->fetchAll();
            
            // Produção por hora (SQLite)
            $sql = "SELECT CAST(strftime('%H', r.hora_registro) AS INTEGER) as hora, SUM(r.quantidade) as total
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega BETWEEN ? AND ?";
            $params = [$data_inicio, $data_fim];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY CAST(strftime('%H', r.hora_registro) AS INTEGER) ORDER BY hora";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $producao_por_hora = $stmt->fetchAll();
            
            // Detalhamento por hora (últimos 7 dias)
            $sql = "SELECT DATE(r.data_entrega) as data, 
                           CAST(strftime('%H', r.hora_registro) AS INTEGER) as hora,
                           SUM(r.quantidade) as total,
                           COUNT(*) as registros
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega >= DATE('now', '-7 days')";
            $params = [];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY DATE(r.data_entrega), CAST(strftime('%H', r.hora_registro) AS INTEGER) ORDER BY data DESC, hora DESC";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $producao_hora_detalhada = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'categorias' => $categorias,
                    'subitens' => $subitens,
                    'producao_diaria' => $producao_diaria,
                    'producao_por_hora' => $producao_por_hora,
                    'producao_hora_detalhada' => $producao_hora_detalhada
                ]
            ]);
            break;
        
        // ========== DASHBOARD POR HORA ==========
        case 'getDashboardHora':
            $data = isset($_GET['data']) ? $_GET['data'] : date('Y-m-d');
            $categoria_id = isset($_GET['categoria_id']) ? $_GET['categoria_id'] : null;
            $funcionario_id = isset($_GET['funcionario_id']) ? $_GET['funcionario_id'] : null;
            
            // Meta total por hora
            $sql = "SELECT COALESCE(SUM(meta_por_hora), 0) as total FROM subitens WHERE ativo = 1";
            if ($categoria_id) $sql .= " AND categoria_id = " . intval($categoria_id);
            $stmt = $db->query($sql);
            $meta_total = intval($stmt->fetch()['total'] ?? 0);
            
            // Total produzido no dia
            $sql = "SELECT COALESCE(SUM(r.quantidade), 0) as total FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ?";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND r.funcionario_id = ?";
                $params[] = $funcionario_id;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $produzido_total = intval($stmt->fetch()['total'] ?? 0);
            
            // Funcionários ativos
            $sql = "SELECT COUNT(DISTINCT r.funcionario_id) as total FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ? AND r.funcionario_id IS NOT NULL";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND r.funcionario_id = ?";
                $params[] = $funcionario_id;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $funcionarios_ativos = intval($stmt->fetch()['total'] ?? 0);
            
            // Produção por hora (SQLite)
            $sql = "SELECT CAST(strftime('%H', r.hora_registro) AS INTEGER) as hora, SUM(r.quantidade) as total
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ? AND r.hora_registro IS NOT NULL";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND r.funcionario_id = ?";
                $params[] = $funcionario_id;
            }
            $sql .= " GROUP BY CAST(strftime('%H', r.hora_registro) AS INTEGER) ORDER BY hora";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $producao_por_hora = $stmt->fetchAll();
            
            // Ranking funcionários
            $sql = "SELECT f.nome as funcionario_nome, COALESCE(SUM(r.quantidade), 0) as total
                    FROM funcionarios f
                    LEFT JOIN revisoes r ON f.id = r.funcionario_id AND r.data_entrega = ?
                    LEFT JOIN subitens s ON r.subitem_id = s.id
                    WHERE f.ativo = 1";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND (s.categoria_id = ? OR s.categoria_id IS NULL)";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND f.id = ?";
                $params[] = $funcionario_id;
            }
            $sql .= " GROUP BY f.id, f.nome HAVING total > 0 ORDER BY total DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $ranking_funcionarios = $stmt->fetchAll();
            
            // Detalhamento
            $sql = "SELECT f.nome as funcionario_nome, 
                           CAST(strftime('%H', r.hora_registro) AS INTEGER) as hora,
                           r.quantidade, s.descricao as item
                    FROM revisoes r
                    INNER JOIN funcionarios f ON r.funcionario_id = f.id
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ? AND r.funcionario_id IS NOT NULL AND r.hora_registro IS NOT NULL";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND r.funcionario_id = ?";
                $params[] = $funcionario_id;
            }
            $sql .= " ORDER BY r.hora_registro DESC, f.nome";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $detalhamento = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'meta_total' => $meta_total,
                    'produzido_total' => $produzido_total,
                    'funcionarios_ativos' => $funcionarios_ativos,
                    'producao_por_hora' => $producao_por_hora,
                    'ranking_funcionarios' => $ranking_funcionarios,
                    'detalhamento' => $detalhamento
                ]
            ], JSON_NUMERIC_CHECK);
            break;

            // ========== NOVA AÇÃO PARA RELATÓRIO MENSAL ==========
        case 'getRevisoesPorPeriodo':
            $data_inicio = $_GET['data_inicio'] ?? date('Y-m-01');
            $data_fim = $_GET['data_fim'] ?? date('Y-m-t');

            $sql = "
                SELECT 
                    r.quantidade, 
                    r.data_entrega, 
                    r.subitem_id, 
                    r.funcionario_id,
                    r.hora_inicio,
                    r.hora_fim,
                    f.nome AS funcionario_nome
                FROM revisoes r
                JOIN funcionarios f ON r.funcionario_id = f.id
                WHERE DATE(r.data_entrega) BETWEEN ? AND ? 
                AND f.ativo = 1
                ORDER BY r.data_entrega, f.nome
            ";
            $params = [$data_inicio, $data_fim];
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $revisoes = $stmt->fetchAll();

            // Nota: O subitem_id é retornado aqui, e a meta_por_hora é buscada no JavaScript (loadSubitens)
            // para o cálculo dinâmico da eficiência no lado do cliente.
            echo json_encode(['success' => true, 'data' => $revisoes], JSON_NUMERIC_CHECK);
            break;
        




        // ========== RESTANTE DO ARQUIVO... continua igual ==========
        // (copie todo o restante do arquivo api.php original a partir da linha 337)
        
        default:
            echo json_encode(['success' => false, 'message' => 'Ação inválida']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
}
?>
        // ========== DASHBOARD ==========
        case 'getDashboardData':
            $data_inicio = $_GET['data_inicio'] ?? date('Y-m-01');
            $data_fim = $_GET['data_fim'] ?? date('Y-m-d');
            $categoria_id = $_GET['categoria_id'] ?? null;
            
            // Performance por categoria
            $sql = "SELECT c.id, c.codigo, c.nome,
                           SUM(s.meta) as meta_total,
                           COALESCE((SELECT SUM(r.quantidade) FROM revisoes r 
                                    INNER JOIN subitens s2 ON r.subitem_id = s2.id 
                                    WHERE s2.categoria_id = c.id 
                                    AND r.data_entrega BETWEEN ? AND ?), 0) as produzido_total
                    FROM categorias c
                    LEFT JOIN subitens s ON c.id = s.categoria_id AND s.ativo = 1
                    WHERE c.ativo = 1";
            
            $params = [$data_inicio, $data_fim];
            if ($categoria_id) {
                $sql .= " AND c.id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY c.id, c.codigo, c.nome ORDER BY c.codigo";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $categorias = $stmt->fetchAll();
            
            foreach ($categorias as &$cat) {
                $cat['percentual'] = calcularPercentual($cat['produzido_total'], $cat['meta_total']);
            }
            
            // Subitens detalhados
            $sql = "SELECT s.id, s.descricao, s.meta, s.ordem,
                           c.codigo as categoria_codigo, c.nome as categoria_nome,
                           COALESCE(SUM(r.quantidade), 0) as produzido
                    FROM subitens s
                    INNER JOIN categorias c ON s.categoria_id = c.id
                    LEFT JOIN revisoes r ON s.id = r.subitem_id AND r.data_entrega BETWEEN ? AND ?
                    WHERE s.ativo = 1 AND c.ativo = 1";
            
            $params = [$data_inicio, $data_fim];
            if ($categoria_id) {
                $sql .= " AND c.id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY s.id ORDER BY c.codigo, s.ordem";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $subitens = $stmt->fetchAll();
            
            foreach ($subitens as &$sub) {
                $sub['percentual'] = calcularPercentual($sub['produzido'], $sub['meta']);
                $sub['status'] = getStatusColor($sub['percentual']);
            }
            
            // Produção por dia
            $sql = "SELECT DATE(r.data_entrega) as data, SUM(r.quantidade) as total
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega BETWEEN ? AND ?";
            $params = [$data_inicio, $data_fim];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY DATE(r.data_entrega) ORDER BY data";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $producao_diaria = $stmt->fetchAll();
            
            // Produção por hora (SQLite)
            $sql = "SELECT CAST(strftime('%H', r.hora_registro) AS INTEGER) as hora, SUM(r.quantidade) as total
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega BETWEEN ? AND ?";
            $params = [$data_inicio, $data_fim];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY CAST(strftime('%H', r.hora_registro) AS INTEGER) ORDER BY hora";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $producao_por_hora = $stmt->fetchAll();
            
            // Detalhamento por hora (últimos 7 dias)
            $sql = "SELECT DATE(r.data_entrega) as data, 
                           CAST(strftime('%H', r.hora_registro) AS INTEGER) as hora,
                           SUM(r.quantidade) as total,
                           COUNT(*) as registros
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega >= DATE('now', '-7 days')";
            $params = [];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            $sql .= " GROUP BY DATE(r.data_entrega), CAST(strftime('%H', r.hora_registro) AS INTEGER) ORDER BY data DESC, hora DESC";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $producao_hora_detalhada = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'categorias' => $categorias,
                    'subitens' => $subitens,
                    'producao_diaria' => $producao_diaria,
                    'producao_por_hora' => $producao_por_hora,
                    'producao_hora_detalhada' => $producao_hora_detalhada
                ]
            ]);
            break;
        
        // ========== DASHBOARD POR HORA ==========
        case 'getDashboardHora':
            $data = isset($_GET['data']) ? $_GET['data'] : date('Y-m-d');
            $categoria_id = isset($_GET['categoria_id']) ? $_GET['categoria_id'] : null;
            $funcionario_id = isset($_GET['funcionario_id']) ? $_GET['funcionario_id'] : null;
            
            // Meta total por hora
            $sql = "SELECT COALESCE(SUM(meta_por_hora), 0) as total FROM subitens WHERE ativo = 1";
            if ($categoria_id) $sql .= " AND categoria_id = " . intval($categoria_id);
            $stmt = $db->query($sql);
            $meta_total = intval($stmt->fetch()['total'] ?? 0);
            
            // Total produzido no dia
            $sql = "SELECT COALESCE(SUM(r.quantidade), 0) as total FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ?";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND r.funcionario_id = ?";
                $params[] = $funcionario_id;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $produzido_total = intval($stmt->fetch()['total'] ?? 0);
            
            // Funcionários ativos
            $sql = "SELECT COUNT(DISTINCT r.funcionario_id) as total FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ? AND r.funcionario_id IS NOT NULL";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND r.funcionario_id = ?";
                $params[] = $funcionario_id;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $funcionarios_ativos = intval($stmt->fetch()['total'] ?? 0);
            
            // Produção por hora (SQLite)
            $sql = "SELECT CAST(strftime('%H', r.hora_registro) AS INTEGER) as hora, SUM(r.quantidade) as total
                    FROM revisoes r
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ? AND r.hora_registro IS NOT NULL";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND r.funcionario_id = ?";
                $params[] = $funcionario_id;
            }
            $sql .= " GROUP BY CAST(strftime('%H', r.hora_registro) AS INTEGER) ORDER BY hora";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $producao_por_hora = $stmt->fetchAll();
            
            // Ranking funcionários
            $sql = "SELECT f.nome as funcionario_nome, COALESCE(SUM(r.quantidade), 0) as total
                    FROM funcionarios f
                    LEFT JOIN revisoes r ON f.id = r.funcionario_id AND r.data_entrega = ?
                    LEFT JOIN subitens s ON r.subitem_id = s.id
                    WHERE f.ativo = 1";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND (s.categoria_id = ? OR s.categoria_id IS NULL)";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND f.id = ?";
                $params[] = $funcionario_id;
            }
            $sql .= " GROUP BY f.id, f.nome HAVING total > 0 ORDER BY total DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $ranking_funcionarios = $stmt->fetchAll();
            
            // Detalhamento
            $sql = "SELECT f.nome as funcionario_nome, 
                           CAST(strftime('%H', r.hora_registro) AS INTEGER) as hora,
                           r.quantidade, s.descricao as item
                    FROM revisoes r
                    INNER JOIN funcionarios f ON r.funcionario_id = f.id
                    INNER JOIN subitens s ON r.subitem_id = s.id
                    WHERE r.data_entrega = ? AND r.funcionario_id IS NOT NULL AND r.hora_registro IS NOT NULL";
            $params = [$data];
            if ($categoria_id) {
                $sql .= " AND s.categoria_id = ?";
                $params[] = $categoria_id;
            }
            if ($funcionario_id) {
                $sql .= " AND r.funcionario_id = ?";
                $params[] = $funcionario_id;
            }
            $sql .= " ORDER BY r.hora_registro DESC, f.nome";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $detalhamento = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'meta_total' => $meta_total,
                    'produzido_total' => $produzido_total,
                    'funcionarios_ativos' => $funcionarios_ativos,
                    'producao_por_hora' => $producao_por_hora,
                    'ranking_funcionarios' => $ranking_funcionarios,
                    'detalhamento' => $detalhamento
                ]
            ], JSON_NUMERIC_CHECK);
            break;

            // ========== NOVA AÇÃO PARA RELATÓRIO MENSAL ==========
        case 'getRevisoesPorPeriodo':
            $data_inicio = $_GET['data_inicio'] ?? date('Y-m-01');
            $data_fim = $_GET['data_fim'] ?? date('Y-m-t');

            $sql = "
                SELECT 
                    r.quantidade, 
                    r.data_entrega, 
                    r.subitem_id, 
                    r.funcionario_id,
                    r.hora_inicio,
                    r.hora_fim,
                    f.nome AS funcionario_nome
                FROM revisoes r
                JOIN funcionarios f ON r.funcionario_id = f.id
                WHERE DATE(r.data_entrega) BETWEEN ? AND ? 
                AND f.ativo = 1
                ORDER BY r.data_entrega, f.nome
            ";
            $params = [$data_inicio, $data_fim];
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $revisoes = $stmt->fetchAll();

            // Nota: O subitem_id é retornado aqui, e a meta_por_hora é buscada no JavaScript (loadSubitens)
            // para o cálculo dinâmico da eficiência no lado do cliente.
            echo json_encode(['success' => true, 'data' => $revisoes], JSON_NUMERIC_CHECK);
            break;
        
        default:
            echo json_encode(['success' => false, 'message' => 'Ação inválida']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
}
?>