<?php
session_start();
include '../../includes/database.php';

// Verificar se está logado
if(!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: ../login.php');
    exit;
}

// Vendas simuladas (usando produtos reais do sistema)
$produtosSistema = getProdutosSimulados();

$vendas = [
    [
        'id' => 1,
        'codigo' => 'V20241215001',
        'data' => '2024-12-15 14:30:00',
        'itens' => 'Chocolate Belga (2x), Morango Silvestre (1x)',
        'total' => (14.90 * 2) + 13.90, // R$ 43,70
        'forma_pagamento' => 'Pix',
        'status' => 'pago'
    ],
    [
        'id' => 2,
        'codigo' => 'V20241215002',
        'data' => '2024-12-15 16:15:00',
        'itens' => 'Pistache Italiano (1x), Lavanda & Mel (1x)',
        'total' => 16.90 + 17.90, // R$ 34,80
        'forma_pagamento' => 'Cartão de Crédito',
        'status' => 'pendente'
    ],
    [
        'id' => 3,
        'codigo' => 'V20241214001',
        'data' => '2024-12-14 10:45:00',
        'itens' => 'Coco Cremoso (2x), Limão Siciliano (1x)',
        'total' => (15.90 * 2) + 12.90, // R$ 44,70
        'forma_pagamento' => 'Dinheiro',
        'status' => 'pago'
    ],
    [
        'id' => 4,
        'codigo' => 'V20241213001',
        'data' => '2024-12-13 18:30:00',
        'itens' => 'Morango Silvestre (3x), Pistache Italiano (1x)',
        'total' => (13.90 * 3) + 16.90, // R$ 61,60
        'forma_pagamento' => 'Pix',
        'status' => 'pago'
    ],
    [
        'id' => 5,
        'codigo' => 'V20241213002',
        'data' => '2024-12-13 20:15:00',
        'itens' => 'Lavanda & Mel (2x), Coco Cremoso (1x)',
        'total' => (17.90 * 2) + 15.90, // R$ 51,70
        'forma_pagamento' => 'Cartão de Crédito',
        'status' => 'pendente'
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Vendas - Dolce Velluto Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        .admin-header {
            background: var(--bordo);
            color: var(--creme);
            padding: 1rem 0;
            margin-bottom: 2rem;
        }
        
        .admin-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            margin: 0;
            padding: 0;
        }
        
        .admin-nav a {
            color: var(--creme);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        
        .admin-nav a:hover {
            background: rgba(255,255,255,0.1);
        }

        .vendas-lista {
            background: var(--creme);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px var(--sombra);
        }

        .venda-item {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid var(--creme-escuro);
            align-items: center;
        }

        .venda-item:last-child {
            border-bottom: none;
        }

        .venda-info h3 {
            margin: 0 0 0.5rem 0;
            color: var(--bordo);
        }

        .venda-detalhes {
            display: flex;
            gap: 1rem;
            font-size: 0.9rem;
            color: #666;
        }

        .venda-total {
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--bordo);
        }

        .status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-pago {
            background: #d4edda;
            color: #155724;
        }

        .status-pendente {
            background: #fff3cd;
            color: #856404;
        }

        .status-cancelado {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-acao {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-detalhes {
            background: var(--bordo);
            color: white;
        }

        .btn-editar {
            background: var(--bordo);
            color: var(--creme);
        }

        .filtros {
            background: var(--creme);
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .filtros select, .filtros input {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .mensagem-filtro {
            text-align: center;
            padding: 2rem;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <div>
                    <h1>Lista de Vendas</h1>
                    <p>Painel Administrativo</p>
                </div>
                <nav>
                    <ul>
                        <li><a href="../dashboard.php">Dashboard</a></li>
                        <li><a href="registrar.php">Registrar Vendas</a></li>
                        <li><a href="listar.php">Ver Vendas</a></li>
                        <li><a href="../produtos/validade.php">Validade</a></li>
                        <li><a href="../pagamentos/configurar.php">Pagamentos</a></li>
                        <li><a href="../logout.php">Sair</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- Filtros -->
        <div class="filtros">
            <div>
                <label for="data-inicio">Data Início:</label>
                <input type="date" id="data-inicio">
            </div>
            <div>
                <label for="data-fim">Data Fim:</label>
                <input type="date" id="data-fim">
            </div>
            <div>
                <label for="status">Status:</label>
                <select id="status">
                    <option value="">Todos</option>
                    <option value="pago">Pago</option>
                    <option value="pendente">Pendente</option>
                </select>
            </div>
            <button class="btn-acao btn-detalhes" onclick="filtrarVendas()">Filtrar</button>
        </div>

        <!-- Lista de Vendas -->
        <div class="vendas-lista" id="vendas-lista">
            <?php foreach($vendas as $venda): ?>
                <div class="venda-item" data-data="<?php echo date('Y-m-d', strtotime($venda['data'])); ?>" data-status="<?php echo $venda['status']; ?>">
                    <div class="venda-info">
                        <h3><?php echo $venda['codigo']; ?></h3>
                        <div class="venda-detalhes">
                            <span><?php echo date('d/m/Y H:i', strtotime($venda['data'])); ?></span>
                        </div>
                    </div>
                    <div class="venda-itens">
                        <strong>Itens:</strong><br>
                        <span><?php echo $venda['itens']; ?></span><br>
                        <small><?php echo $venda['forma_pagamento']; ?></small>
                    </div>
                    <div class="venda-total">
                        R$ <?php echo number_format($venda['total'], 2, ',', '.'); ?>
                    </div>
                    <div>
                        <span class="status status-<?php echo $venda['status']; ?>">
                            <?php echo ucfirst($venda['status']); ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script>
        function filtrarVendas() {
            const dataInicio = document.getElementById('data-inicio').value;
            const dataFim = document.getElementById('data-fim').value;
            const status = document.getElementById('status').value;
            const vendasLista = document.getElementById('vendas-lista');
            const vendasItens = vendasLista.querySelectorAll('.venda-item');

            let vendasVisiveis = 0;

            vendasItens.forEach(item => {
                const dataVenda = item.getAttribute('data-data');
                const statusVenda = item.getAttribute('data-status');

                let mostrar = true;

                // Filtro por data
                if (dataInicio && dataVenda < dataInicio) {
                    mostrar = false;
                }
                if (dataFim && dataVenda > dataFim) {
                    mostrar = false;
                }

                // Filtro por status
                if (status && statusVenda !== status) {
                    mostrar = false;
                }

                if (mostrar) {
                    item.style.display = 'grid';
                    vendasVisiveis++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Mostrar mensagem se não houver vendas visíveis
            let mensagemExistente = vendasLista.querySelector('.mensagem-filtro');
            if (mensagemExistente) {
                mensagemExistente.remove();
            }

            if (vendasVisiveis === 0) {
                const mensagem = document.createElement('div');
                mensagem.className = 'mensagem-filtro';
                mensagem.textContent = 'Nenhuma venda encontrada com os filtros aplicados.';
                vendasLista.appendChild(mensagem);
            }
        }

        // Limpar filtros
        function limparFiltros() {
            document.getElementById('data-inicio').value = '';
            document.getElementById('data-fim').value = '';
            document.getElementById('status').value = '';
            filtrarVendas();
        }

        // Aplicar filtros automaticamente quando mudar os campos
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('data-inicio').addEventListener('change', filtrarVendas);
            document.getElementById('data-fim').addEventListener('change', filtrarVendas);
            document.getElementById('status').addEventListener('change', filtrarVendas);
        });
    </script>
</body>
</html>
