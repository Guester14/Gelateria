<?php
// AQUI SERÁ FEITA A CONEXÃO COM O BANCO DE DADOS
// Este arquivo será implementado posteriormente pela pessoa responsável pelo banco

function conectarBanco() {
    /*
    EXEMPLO DE COMO FICARÁ A CONEXÃO:

    $host = 'localhost';
    $dbname = 'gelateria';
    $username = 'usuario';
    $password = 'senha';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        echo "Erro na conexão: " . $e->getMessage();
        return null;
    }
    */

    // Por enquanto retorna null (será implementado depois)
    return null;
}

// Função para criar tabelas (executar uma vez)
function criarTabelasSistema() {
    $pdo = conectarBanco();
    if(!$pdo) return false;

    $queries = [
        // Tabela de administradores
        "CREATE TABLE IF NOT EXISTS administradores (
            id INT PRIMARY KEY AUTO_INCREMENT,
            usuario VARCHAR(50) UNIQUE NOT NULL,
            senha VARCHAR(255) NOT NULL,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",

        // Tabela de formas de pagamento
        "CREATE TABLE IF NOT EXISTS formas_pagamento (
            id INT PRIMARY KEY AUTO_INCREMENT,
            nome VARCHAR(50) NOT NULL,
            descricao TEXT,
            taxa DECIMAL(5,2) DEFAULT 0,
            prazo_dias INT DEFAULT 0,
            ativo BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",

        // Tabela de vendas
        "CREATE TABLE IF NOT EXISTS vendas (
            id INT PRIMARY KEY AUTO_INCREMENT,
            codigo_venda VARCHAR(20) UNIQUE NOT NULL,
            valor_total DECIMAL(10,2) NOT NULL,
            forma_pagamento_id INT,
            observacoes TEXT,
            status ENUM('pendente', 'pago', 'cancelado') DEFAULT 'pendente',
            data_venda TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (forma_pagamento_id) REFERENCES formas_pagamento(id)
        )",

        // Tabela de itens da venda
        "CREATE TABLE IF NOT EXISTS itens_venda (
            id INT PRIMARY KEY AUTO_INCREMENT,
            venda_id INT,
            produto_id INT,
            quantidade INT NOT NULL,
            preco_unitario DECIMAL(8,2) NOT NULL,
            FOREIGN KEY (venda_id) REFERENCES vendas(id) ON DELETE CASCADE
        )",

        // Tabela para controle de validade
        "CREATE TABLE IF NOT EXISTS produtos_validade (
            id INT PRIMARY KEY AUTO_INCREMENT,
            produto_id INT,
            lote VARCHAR(50),
            data_validade DATE NOT NULL,
            quantidade INT NOT NULL,
            notificado BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    ];

    try {
        foreach($queries as $query) {
            $pdo->exec($query);
        }
        return true;
    } catch(PDOException $e) {
        error_log("Erro ao criar tabelas: " . $e->getMessage());
        return false;
    }
}

// Função para inserir administrador padrão
function criarAdminPadrao() {
    $pdo = conectarBanco();
    if(!$pdo) return false;

    $senhaHash = password_hash('admin123', PASSWORD_DEFAULT);

    $sql = "INSERT IGNORE INTO administradores (usuario, senha, nome, email)
            VALUES ('admin', ?, 'Administrador', 'admin@dolcevelluto.com.br')";

    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$senhaHash]);
    } catch(PDOException $e) {
        return false;
    }
}

function salvarContato($dados) {
    $pdo = conectarBanco();

    if($pdo) {
        /*
        EXEMPLO DE COMO SERÁ IMPLEMENTADO:

        $sql = "INSERT INTO contatos (nome, email, telefone, assunto, mensagem, data_contato)
                VALUES (:nome, :email, :telefone, :assunto, :mensagem, NOW())";

        $stmt = $pdo->prepare($sql);
        return $stmt->execute($dados);
        */

        // Simulação de sucesso (remover quando o banco for implementado)
        return true;
    }

    return false;
}

// Nova função para verificar login (SIMULAÇÃO - sem banco ainda)
function verificarLogin($usuario, $senha) {
    // Por enquanto, simulação - depois será com banco real
    if($usuario === 'admin' && $senha === 'admin123') {
        return [
            'id' => 1,
            'usuario' => 'admin',
            'nome' => 'Administrador',
            'email' => 'admin@dolcevelluto.com.br'
        ];
    }
    return false;
}

// Função para simular dados (remover quando tiver banco)
function getVendasSimuladas() {
    return [
        [
            'id' => 1,
            'codigo' => 'V20241215001',
            'data' => '2024-12-15 14:30:00',
            'total' => 45.70,
            'forma_pagamento' => 'Pix',
            'status' => 'pago'
        ],
        [
            'id' => 2,
            'codigo' => 'V20241215002',
            'data' => '2024-12-15 16:15:00',
            'total' => 28.90,
            'forma_pagamento' => 'Cartão de Crédito',
            'status' => 'pendente'
        ]
    ];
}

function getProdutosSimulados() {
    return [
        1 => ['nome' => 'Chocolate Belga', 'preco' => 14.90, 'categoria' => 'classicos'],
        2 => ['nome' => 'Morango Silvestre', 'preco' => 13.90, 'categoria' => 'classicos'],
        3 => ['nome' => 'Pistache Italiano', 'preco' => 16.90, 'categoria' => 'especiais'],
        4 => ['nome' => 'Lavanda & Mel', 'preco' => 17.90, 'categoria' => 'especiais'],
        5 => ['nome' => 'Coco Cremoso', 'preco' => 15.90, 'categoria' => 'veganos'],
        6 => ['nome' => 'Limão Siciliano', 'preco' => 12.90, 'categoria' => 'veganos']
    ];
}

function getFormasPagamentoSimuladas() {
    // Carregar configurações salvas na sessão
    $configuracoes = [
        'taxa_debito' => 1.5,
        'prazo_debito' => 1,
        'taxa_credito' => 3.0,
        'prazo_credito' => 30,
        'parcelas_max' => 12
    ];

    // Verificar se há dados salvos na sessão
    if(isset($_SESSION['pagamento_config'])) {
        $configuracoes = array_merge($configuracoes, $_SESSION['pagamento_config']);
    }

    return [
        1 => ['nome' => 'Dinheiro', 'taxa' => 0, 'prazo' => 0],
        2 => ['nome' => 'Pix', 'taxa' => 0, 'prazo' => 0],
        3 => ['nome' => 'Cartão de Débito', 'taxa' => $configuracoes['taxa_debito'], 'prazo' => $configuracoes['prazo_debito']],
        4 => ['nome' => 'Cartão de Crédito', 'taxa' => $configuracoes['taxa_credito'], 'prazo' => $configuracoes['prazo_credito']]
    ];
}

function getProdutosValidadeSimulados() {
    $produtos = getProdutosSimulados();
    $hoje = date('Y-m-d');

    return [
        [
            'id' => 1,
            'produto_id' => 1,
            'nome' => $produtos[1]['nome'],
            'tipo' => 'Perecível',
            'fornecedor' => 'Fábrica Italiana de Cacau',
            'quantidade' => 25,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 10 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 5 days')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' + 3 days')),
            'lote' => 'CHOC-2024-001'
        ],
        [
            'id' => 2,
            'produto_id' => 2,
            'nome' => $produtos[2]['nome'],
            'tipo' => 'Perecível',
            'fornecedor' => 'Fazenda Silvestre Brasil',
            'quantidade' => 18,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 8 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 3 days')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' + 5 days')),
            'lote' => 'MORA-2024-002'
        ],
        [
            'id' => 3,
            'produto_id' => 3,
            'nome' => $produtos[3]['nome'],
            'tipo' => 'Perecível',
            'fornecedor' => 'Importadora Mediterrânea',
            'quantidade' => 12,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 15 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 7 days')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' - 2 days')),
            'lote' => 'PIST-2024-003'
        ],
        [
            'id' => 4,
            'produto_id' => 4,
            'nome' => $produtos[4]['nome'],
            'tipo' => 'Perecível',
            'fornecedor' => 'Produtora Orgânica Natural',
            'quantidade' => 30,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 12 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 6 days')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' + 15 days')),
            'lote' => 'LAVA-2024-004'
        ],
        [
            'id' => 5,
            'produto_id' => 5,
            'nome' => $produtos[5]['nome'],
            'tipo' => 'Perecível',
            'fornecedor' => 'Coco Brasil Ltda',
            'quantidade' => 22,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 20 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 10 days')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' + 45 days')),
            'lote' => 'COCO-2024-005'
        ],
        [
            'id' => 6,
            'produto_id' => 6,
            'nome' => $produtos[6]['nome'],
            'tipo' => 'Perecível',
            'fornecedor' => 'Citrus do Mediterrâneo',
            'quantidade' => 15,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 25 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 12 days')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' + 60 days')),
            'lote' => 'LIMA-2024-006'
        ],
        [
            'id' => 7,
            'nome' => 'Leite',
            'tipo' => 'Perecível',
            'fornecedor' => 'Laticínios São Paulo',
            'quantidade' => 50,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 3 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 1 day')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' + 7 days')),
            'lote' => 'LEITE-2024-007'
        ],
        [
            'id' => 8,
            'nome' => 'Calda de Chocolate',
            'tipo' => 'Não Perecível',
            'fornecedor' => 'Doces do Brasil',
            'quantidade' => 35,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 30 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 15 days')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' + 180 days')),
            'lote' => 'CALDA-2024-008'
        ],
        [
            'id' => 9,
            'nome' => 'Açaí',
            'tipo' => 'Perecível',
            'fornecedor' => 'Frutas da Amazônia',
            'quantidade' => 20,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 5 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 2 days')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' + 10 days')),
            'lote' => 'ACAI-2024-009'
        ],
        [
            'id' => 10,
            'nome' => 'Base Neutra',
            'tipo' => 'Não Perecível',
            'fornecedor' => 'Ingredientes Industriais Ltda',
            'quantidade' => 40,
            'data_producao' => date('Y-m-d', strtotime($hoje . ' - 45 days')),
            'data_recebimento' => date('Y-m-d', strtotime($hoje . ' - 20 days')),
            'data_validade' => date('Y-m-d', strtotime($hoje . ' + 365 days')),
            'lote' => 'BASE-2024-010'
        ]
    ];
}

function getProdutosPorStatusValidade() {
    $produtos = getProdutosValidadeSimulados();
    $hoje = date('Y-m-d');

    $vencidos = [];
    $vencendo7dias = [];
    $vencendo30dias = [];
    $validos = [];

    foreach($produtos as $produto) {
        $diasRestantes = (strtotime($produto['data_validade']) - strtotime($hoje)) / (60 * 60 * 24);

        if($diasRestantes < 0) {
            $vencidos[] = array_merge($produto, ['dias_restantes' => abs($diasRestantes)]);
        } elseif($diasRestantes <= 7) {
            $vencendo7dias[] = array_merge($produto, ['dias_restantes' => $diasRestantes]);
        } elseif($diasRestantes <= 30) {
            $vencendo30dias[] = array_merge($produto, ['dias_restantes' => $diasRestantes]);
        } else {
            $validos[] = array_merge($produto, ['dias_restantes' => $diasRestantes]);
        }
    }

    return [
        'vencidos' => $vencidos,
        'vencendo_7_dias' => $vencendo7dias,
        'vencendo_30_dias' => $vencendo30dias,
        'validos' => $validos
    ];
}
?>
