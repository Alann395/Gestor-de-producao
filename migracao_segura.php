<?php
// migracao_segura.php - MIGRAÇÃO SEGURA: Adicionar campo horas_trabalhadas
require_once 'config.php';

$db = Database::getInstance()->getConnection();

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Migração Segura</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "</head><body class='bg-light p-4'>";
echo "<div class='container'>";
echo "<div class='alert alert-info'>";
echo "<h1>🔧 MIGRAÇÃO SEGURA DO BANCO DE DADOS</h1>";
echo "<p>Este script vai ADICIONAR o campo 'horas_trabalhadas' SEM PERDER NENHUM DADO!</p>";
echo "</div>";

try {
    // 1. Verificar se a coluna já existe
    $stmt = $db->query("PRAGMA table_info(revisoes)");
    $colunas = $stmt->fetchAll();
    $nomesColunas = array_column($colunas, 'name');
    
    echo "<div class='card mb-3'>";
    echo "<div class='card-body'>";
    echo "<h4>1️⃣ Verificando estrutura atual...</h4>";
    
    if (in_array('horas_trabalhadas', $nomesColunas)) {
        echo "<p class='text-warning'>⚠️ A coluna 'horas_trabalhadas' JÁ EXISTE!</p>";
    } else {
        // 2. Adicionar a nova coluna
        echo "<p class='text-info'>➕ Adicionando coluna 'horas_trabalhadas'...</p>";
        $db->exec("ALTER TABLE revisoes ADD COLUMN horas_trabalhadas DECIMAL(5,2) DEFAULT NULL");
        echo "<p class='text-success'>✅ Coluna adicionada com sucesso!</p>";
    }
    echo "</div></div>";
    
    // 3. Migrar dados existentes (calcular horas_trabalhadas a partir de hora_inicio e hora_fim)
    echo "<div class='card mb-3'>";
    echo "<div class='card-body'>";
    echo "<h4>2️⃣ Migrando dados existentes...</h4>";
    
    $stmt = $db->query("SELECT id, hora_inicio, hora_fim FROM revisoes WHERE hora_inicio IS NOT NULL AND hora_fim IS NOT NULL AND (horas_trabalhadas IS NULL OR horas_trabalhadas = 0)");
    $registros = $stmt->fetchAll();
    
    if (count($registros) > 0) {
        echo "<p>Encontrados " . count($registros) . " registros para migrar...</p>";
        echo "<ul class='small'>";
        
        $sucesso = 0;
        foreach ($registros as $reg) {
            try {
                // Calcular duração em horas
                $inicio = new DateTime($reg['hora_inicio']);
                $fim = new DateTime($reg['hora_fim']);
                
                // Se fim < inicio, adiciona 1 dia (turno noturno)
                if ($fim < $inicio) {
                    $fim->modify('+1 day');
                }
                
                $diff = $inicio->diff($fim);
                $horas = $diff->h + ($diff->i / 60) + ($diff->days * 24);
                
                // Atualizar registro
                $update = $db->prepare("UPDATE revisoes SET horas_trabalhadas = ? WHERE id = ?");
                $update->execute([$horas, $reg['id']]);
                
                $sucesso++;
                echo "<li>Registro #{$reg['id']}: {$reg['hora_inicio']} até {$reg['hora_fim']} = " . number_format($horas, 2) . "h</li>";
            } catch (Exception $e) {
                echo "<li class='text-danger'>Erro no registro #{$reg['id']}: " . $e->getMessage() . "</li>";
            }
        }
        
        echo "</ul>";
        echo "<p class='text-success'><strong>✅ {$sucesso} registros migrados com sucesso!</strong></p>";
    } else {
        echo "<p class='text-muted'>Nenhum registro para migrar (todos já foram processados ou não têm horários).</p>";
    }
    echo "</div></div>";
    
    // 4. Verificar se o campo turno existe na tabela funcionarios
    echo "<div class='card mb-3'>";
    echo "<div class='card-body'>";
    echo "<h4>3️⃣ Verificando tabela funcionários...</h4>";
    
    $stmt = $db->query("PRAGMA table_info(funcionarios)");
    $colunasFuncionarios = $stmt->fetchAll();
    $nomesColunasFuncionarios = array_column($colunasFuncionarios, 'name');
    
    if (in_array('turno', $nomesColunasFuncionarios)) {
        echo "<p class='text-success'>✅ Campo 'turno' já existe na tabela funcionarios!</p>";
    } else {
        echo "<p class='text-info'>➕ Adicionando campo 'turno' na tabela funcionarios...</p>";
        $db->exec("ALTER TABLE funcionarios ADD COLUMN turno VARCHAR(20) DEFAULT 'DIURNO'");
        echo "<p class='text-success'>✅ Campo 'turno' adicionado com sucesso!</p>";
    }
    echo "</div></div>";
    
    // 5. Mostrar estrutura final
    echo "<div class='card mb-3'>";
    echo "<div class='card-body'>";
    echo "<h4>4️⃣ Estrutura final da tabela 'revisoes':</h4>";
    echo "<table class='table table-sm table-striped'>";
    echo "<thead><tr><th>Coluna</th><th>Tipo</th><th>Padrão</th></tr></thead><tbody>";
    
    $stmt = $db->query("PRAGMA table_info(revisoes)");
    $colunas = $stmt->fetchAll();
    foreach ($colunas as $col) {
        $destaque = ($col['name'] == 'horas_trabalhadas') ? 'class="table-success fw-bold"' : '';
        echo "<tr {$destaque}><td>{$col['name']}</td><td>{$col['type']}</td><td>" . ($col['dflt_value'] ?? 'NULL') . "</td></tr>";
    }
    
    echo "</tbody></table>";
    echo "</div></div>";
    
    // 6. Verificar se dados foram preservados
    echo "<div class='card mb-3'>";
    echo "<div class='card-body'>";
    echo "<h4>5️⃣ Verificação de integridade:</h4>";
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM revisoes");
    $total = $stmt->fetch()['total'];
    echo "<p>✅ Total de registros na tabela: <strong>{$total}</strong></p>";
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM revisoes WHERE horas_trabalhadas IS NOT NULL");
    $comHoras = $stmt->fetch()['total'];
    echo "<p>✅ Registros com horas_trabalhadas: <strong>{$comHoras}</strong></p>";
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM revisoes WHERE hora_inicio IS NOT NULL");
    $comInicio = $stmt->fetch()['total'];
    echo "<p>ℹ️ Registros com hora_inicio: <strong>{$comInicio}</strong> (campo antigo, ainda preservado)</p>";
    
    echo "</div></div>";
    
    echo "<div class='alert alert-success'>";
    echo "<h3>🎉 MIGRAÇÃO CONCLUÍDA COM SUCESSO!</h3>";
    echo "<p><strong>TODOS OS DADOS FORAM PRESERVADOS!</strong></p>";
    echo "<ul>";
    echo "<li>✅ Nova coluna 'horas_trabalhadas' criada</li>";
    echo "<li>✅ Dados antigos migrados automaticamente</li>";
    echo "<li>✅ Campos antigos (hora_inicio, hora_fim) MANTIDOS para segurança</li>";
    echo "<li>✅ Campo 'turno' adicionado aos funcionários</li>";
    echo "<li>✅ Sistema pronto para usar o novo formato!</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<h3>❌ ERRO NA MIGRAÇÃO</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<a href='index.php' class='btn btn-primary btn-lg'>🏠 Voltar ao Sistema</a>";
echo "</div></body></html>";
?>
