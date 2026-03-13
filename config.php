<?php
// config.php - Configuração com SQLite (sem necessidade de MySQL)

class Database {
    private static $instance = null;
    private $conn;
    
    private function __construct() {
        try {
            // Caminho do banco de dados SQLite (na mesma pasta)
            $dbPath = __DIR__ . '/database.sqlite';
            
            $this->conn = new PDO("sqlite:" . $dbPath);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // Criar tabelas se não existirem
            $this->criarTabelas();
            
        } catch(PDOException $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }
    
    private function criarTabelas() {
        // Tabela CATEGORIAS
        $this->conn->exec("CREATE TABLE IF NOT EXISTS categorias (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            codigo VARCHAR(10) NOT NULL UNIQUE,
            nome VARCHAR(255) NOT NULL,
            ativo INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Tabela FUNCIONARIOS
        $this->conn->exec("CREATE TABLE IF NOT EXISTS funcionarios (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome VARCHAR(100) NOT NULL,
            matricula VARCHAR(20) NOT NULL UNIQUE,
            cargo VARCHAR(50),
            meta_hora INTEGER DEFAULT 0,
            ativo INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            
        )");


// Atualizar tabela de funcionarios. 

// Em config.php, na função criarTabelas(), ADICIONAR:


        // Tabela SUBITENS
        $this->conn->exec("CREATE TABLE IF NOT EXISTS subitens (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            categoria_id INTEGER NOT NULL,
            ordem INTEGER NOT NULL,
            descricao VARCHAR(255) NOT NULL,
            meta INTEGER DEFAULT 0,
            meta_por_hora INTEGER DEFAULT 0,
            ativo INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        )");
        
        // Tabela REVISOES
        $this->conn->exec("CREATE TABLE IF NOT EXISTS revisoes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            subitem_id INTEGER NOT NULL,
            funcionario_id INTEGER,
            quantidade INTEGER NOT NULL,
            data_entrega DATE NOT NULL,
            hora_registro TIME DEFAULT '00:00:00',
            hora_inicio TIME DEFAULT NULL,
            hora_fim TIME DEFAULT NULL,
            observacao TEXT,
            usuario VARCHAR(100),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (subitem_id) REFERENCES subitens(id),
            FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id)
        )");
        
        // Inserir dados iniciais se tabelas estiverem vazias
        $this->inserirDadosIniciais();
    }
    
    private function inserirDadosIniciais() {
        // Verificar se já tem dados
        $stmt = $this->conn->query("SELECT COUNT(*) as total FROM categorias");
        $count = $stmt->fetch()['total'];
        
        if ($count == 0) {
            // Inserir categorias
            $this->conn->exec("INSERT INTO categorias (codigo, nome) VALUES 
                ('001', 'FRONHA'),
                ('002', 'LENCOL COM ELASTICO'),
                ('003', 'SOBRE LENCOL 4 lados')
            ");
            
            // Inserir funcionários de exemplo
            $this->conn->exec("INSERT INTO funcionarios (nome, matricula, cargo, meta_hora) VALUES 
                ('João Silva', 'FUNC001', 'Costureiro', 10),
                ('Maria Santos', 'FUNC002', 'Costureira', 12),
                ('Pedro Oliveira', 'FUNC003', 'Costureiro', 8),
                ('Ana Costa', 'FUNC004', 'Costureira', 11),
                ('Carlos Souza', 'FUNC005', 'Costureiro', 9)
            ");
            
            // Inserir subitens
            $this->conn->exec("INSERT INTO subitens (categoria_id, ordem, descricao, meta, meta_por_hora) VALUES 
                (1, 1, 'Fechar fronha saco com 1 emenda', 65, 9),
                (1, 2, 'Fechar fronha saco inteira', 72, 9),
                (1, 3, 'Fechar fronha lisa com tampo (jogos) royal', 56, 7),
                (1, 4, 'Fechar fronha com renda', 50, 7),
                (1, 5, 'Fechar fronha royal inteira e Karsten', 65, 9),
                (2, 1, 'Fechar pencil Solteiro / com emenda', 60, 8),
                (2, 2, 'Fechar pencil solteiro/king com emenda', 55, 7),
                (2, 3, 'Fechar pencil casal com emenda', 50, 7),
                (2, 4, 'Fechar pencil casal sem emenda', 55, 7),
                (2, 5, 'Fechar pencil queen e king com emenda', 32, 4),
                (2, 6, 'Passar elastico solteiro', 57, 8),
                (2, 7, 'Passar elastico solt/king', 52, 7),
                (2, 8, 'Passar elastico casal', 50, 7),
                (2, 9, 'Passar elastico queen e king', 42, 6),
                (2, 10, 'Passar elastico Solt Lufamar', 20, 3),
                (3, 1, 'Bainha 4 lados solteiro e solt king', 34, 5),
                (3, 2, 'Bainha 4 lados casal', 30, 4),
                (3, 3, 'Bainha 4 lados queen e king', 25, 4)
            ");
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->conn;
    }
}

// Funções auxiliares
function formatNumber($number) {
    return number_format($number, 0, ',', '.');
}

function formatDate($date) {
    if (empty($date)) return '';
    return date('d/m/Y', strtotime($date));
}

function calcularPercentual($realizado, $meta) {
    if ($meta == 0) return 0;
    return round(($realizado / $meta) * 100, 1);
}

function getStatusColor($percentual) {
    if ($percentual >= 100) return 'success';
    if ($percentual >= 80) return 'warning';
    if ($percentual >= 50) return 'info';
    return 'danger';
}

function getStatusBadge($percentual) {
    if ($percentual >= 100) return '<span class="badge bg-success">Atingido</span>';
    if ($percentual >= 80) return '<span class="badge bg-warning">Quase lá</span>';
    if ($percentual >= 50) return '<span class="badge bg-info">Em progresso</span>';
    return '<span class="badge bg-danger">Crítico</span>';
}

session_start();
?>