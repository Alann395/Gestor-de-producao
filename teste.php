<?php
// adicionar_colunas_hora.php - Adicionar colunas hora_inicio e hora_fim
require_once 'config.php';

$db = Database::getInstance()->getConnection();

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Adicionar Colunas</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "</head><body class='bg-dark text-white p-4'>";
echo "<div class='container'><h1 class='text-success'>🔧 Adicionar Colunas: hora_inicio e hora_fim</h1><hr>";

try {
    // Verificar se as colunas já existem
    $stmt = $db->query("PRAGMA table_info(revisoes)");
    $colunas = $stmt->fetchAll();
    $nomesColunas = array_column($colunas, 'name');
    
    if (in_array('hora_inicio', $nomesColunas)) {
        echo "<p class='text-warning'>⚠️ A coluna 'hora_inicio' já existe!</p>";
    } else {
        $db->exec("ALTER TABLE revisoes ADD COLUMN hora_inicio TIME DEFAULT NULL");
        echo "<p class='text-success'>✅ Coluna 'hora_inicio' adicionada com sucesso!</p>";
    }
    
    if (in_array('hora_fim', $nomesColunas)) {
        echo "<p class='text-warning'>⚠️ A coluna 'hora_fim' já existe!</p>";
    } else {
        $db->exec("ALTER TABLE revisoes ADD COLUMN hora_fim TIME DEFAULT NULL");
        echo "<p class='text-success'>✅ Coluna 'hora_fim' adicionada com sucesso!</p>";
    }
    
    echo "<hr><h3 class='text-success'>✅ Banco de dados atualizado!</h3>";
    echo "<p>Agora você pode usar os campos hora_inicio e hora_fim nos registros.</p>";
    
    // Mostrar estrutura atualizada
    echo "<h5 class='mt-4'>Estrutura atual da tabela 'revisoes':</h5>";
    echo "<table class='table table-dark table-sm'><thead><tr><th>Coluna</th><th>Tipo</th><th>Padrão</th></tr></thead><tbody>";
    $stmt = $db->query("PRAGMA table_info(revisoes)");
    $colunas = $stmt->fetchAll();
    foreach ($colunas as $col) {
        echo "<tr><td><strong>{$col['name']}</strong></td><td>{$col['type']}</td><td>" . ($col['dflt_value'] ?? 'NULL') . "</td></tr>";
    }
    echo "</tbody></table>";
    
} catch (Exception $e) {
    echo "<p class='text-danger'>❌ Erro: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<a href='revisoes.php' class='btn btn-primary btn-lg me-2'>📋 Ir para Revisões</a>";
echo "<a href='index.php' class='btn btn-secondary btn-lg'>🏠 Voltar ao Sistema</a>";
echo "</div></body></html>";
?>