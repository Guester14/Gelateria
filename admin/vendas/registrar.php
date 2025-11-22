<?php
session_start();
include '../../includes/database.php';

// Verificar se está logado
if(!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: ../login.php');
    exit;
}

// Usar funções do database.php
$produtos = getProdutosSimulados();
$formasPagamento = getFormasPagamentoSimuladas();

// Carregar configurações salvas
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

// Processar venda
$sucesso = '';
$erro = '';

if($_SERVER['REQUEST_METHOD'] == 'POST')

// Processar venda
$sucesso = '';
$erro = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $itens = $_POST['itens'] ?? [];
    $formaPagamento = $_POST['forma_pagamento'] ?? '';
    $status = $_POST['status'] ?? '';
    $observacoes = trim($_POST['observacoes'] ?? '');

    if(empty($itens)) {
        $erro = "Adicione pelo menos um produto à venda.";
    } elseif(empty($formaPagamento)) {
        $erro = "Selecione uma forma de pagamento.";
    } elseif(empty($status)) {
        $erro = "Selecione o status da venda.";
    } else {
        // Calcular total
        $total = 0;
        foreach($itens as $item) {
            if(isset($produtos[$item['produto_id']])) {
                $total += $produtos[$item['produto_id']]['preco'] * $item['quantidade'];
            }
        }
        
        // Aplicar taxa da forma de pagamento
        $taxa = $formasPagamento[$formaPagamento]['taxa'] ?? 0;
        $totalComTaxa = $total + ($total * $taxa / 100);
        
        // Simular salvamento no banco
        $codigoVenda = 'V' . date('Ymd') . rand(1000, 9999);
        
        $sucesso = "Venda registrada com sucesso!<br>
                   <strong>Código:</strong> {$codigoVenda}<br>
                   <strong>Total:</strong> R$ " . number_format($totalComTaxa, 2, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Venda - Dolce Velluto Admin</title>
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

        .venda-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
        }

        .produtos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .produto-card {
            background: var(--creme);
            border: 2px solid var(--creme-escuro);
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .produto-card:hover {
            border-color: var(--bordo);
            transform: translateY(-2px);
        }

        .produto-card.selecionado {
            border-color: var(--dourado);
            background: #fffaf0;
        }

        .produto-preco {
            color: var(--bordo);
            font-weight: bold;
            font-size: 1.1rem;
            margin: 0.5rem 0;
        }

        .quantidade-control {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .quantidade-control button {
            background: var(--bordo);
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
        }

        .quantidade-control input {
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 0.2rem;
        }

        .resumo-venda {
            background: var(--creme);
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 3px 10px var(--sombra);
            position: sticky;
            top: 2rem;
        }

        .itens-lista {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 1rem;
        }

        .item-venda {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--creme-escuro);
        }

        .item-info {
            flex-grow: 1;
        }

        .item-nome {
            font-weight: 500;
        }

        .item-detalhes {
            font-size: 0.9rem;
            color: #666;
        }

        .btn-remover {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.2rem 0.5rem;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .total-venda {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--bordo);
            text-align: center;
            margin: 1rem 0;
            padding: 1rem;
            background: var(--creme-escuro);
            border-radius: 5px;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--bordo);
        }

        .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .btn-finalizar {
            width: 100%;
            background: var(--bordo);
            color: var(--creme);
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-finalizar:hover {
            background: var(--dourado);
            transform: translateY(-2px);
        }

        .mensagem {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: center;
        }

        .sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <div>
                    <h1>Registrar Venda</h1>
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
        <?php if($sucesso): ?>
            <div class="mensagem sucesso"><?php echo $sucesso; ?></div>
        <?php endif; ?>
        
        <?php if($erro): ?>
            <div class="mensagem erro"><?php echo $erro; ?></div>
        <?php endif; ?>

        <div class="venda-container">
            <!-- Seleção de Produtos -->
            <div>
                <h2>Selecionar Produtos</h2>
                <div class="produtos-grid" id="produtos-grid">
                    <?php foreach($produtos as $id => $produto): ?>
                        <div class="produto-card" data-produto-id="<?php echo $id; ?>" 
                             data-preco="<?php echo $produto['preco']; ?>">
                            <div class="produto-nome"><?php echo $produto['nome']; ?></div>
                            <div class="produto-preco">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></div>
                            <div class="produto-categoria" style="font-size: 0.8rem; color: #666;">
                                <?php echo ucfirst($produto['categoria']); ?>
                            </div>
                            <div class="quantidade-control" style="display: none;">
                                <button type="button" class="btn-diminuir">-</button>
                                <input type="number" value="1" min="1" max="10" class="quantidade">
                                <button type="button" class="btn-aumentar">+</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Resumo da Venda -->
            <div class="resumo-venda">
                <h2>Resumo da Venda</h2>
                
                <form method="POST" id="form-venda">
                    <div class="itens-lista" id="itens-lista">
                        <!-- Itens serão adicionados aqui via JavaScript -->
                        <div style="text-align: center; color: #666; padding: 2rem;">
                            Nenhum produto selecionado
                        </div>
                    </div>

                    <div class="total-venda" id="total-venda">
                        Total: R$ 0,00
                    </div>

                    <div class="form-group">
                        <label for="forma_pagamento">Forma de Pagamento *</label>
                        <select name="forma_pagamento" id="forma_pagamento" required>
                            <option value="">Selecione...</option>
                            <?php foreach($formasPagamento as $id => $forma): ?>
                                <option value="<?php echo $id; ?>">
                                    <?php echo $forma['nome']; ?>
                                    <?php if($forma['taxa'] > 0): ?>
                                        (Taxa: <?php echo $forma['taxa']; ?>%)
                                    <?php endif; ?>
                                    <?php if($id == 4): ?>
                                        - Até <?php echo $configuracoes['parcelas_max']; ?>x
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status da Venda *</label>
                        <select name="status" id="status" required>
                            <option value="">Selecione...</option>
                            <option value="pago">Pago</option>
                            <option value="pendente">Pendente</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="observacoes">Observações</label>
                        <textarea name="observacoes" id="observacoes" rows="3"
                                  placeholder="Observações sobre a venda..."></textarea>
                    </div>

                    <button type="submit" class="btn-finalizar">
                         Finalizar Venda
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
        class GerenciadorVenda {
            constructor() {
                this.itens = [];
                this.produtos = <?php echo json_encode($produtos); ?>;
                this.formasPagamento = <?php echo json_encode($formasPagamento); ?>;
                this.init();
            }

            init() {
                this.bindEvents();
                this.atualizarResumo();
            }

            bindEvents() {
                // Clique nos produtos
                document.querySelectorAll('.produto-card').forEach(card => {
                    card.addEventListener('click', (e) => {
                        if(!e.target.classList.contains('btn-diminuir') && 
                           !e.target.classList.contains('btn-aumentar') &&
                           e.target.type !== 'number') {
                            this.adicionarProduto(card);
                        }
                    });
                });

                // Alteração da forma de pagamento
                document.getElementById('forma_pagamento').addEventListener('change', () => {
                    this.atualizarResumo();
                });

                // Delegation para botões de remover
                document.getElementById('itens-lista').addEventListener('click', (e) => {
                    if(e.target.classList.contains('btn-remover')) {
                        const produtoId = parseInt(e.target.dataset.produtoId);
                        this.removerProduto(produtoId);
                    }
                });
            }

            adicionarProduto(card) {
                const produtoId = parseInt(card.dataset.produtoId);
                const quantidadeInput = card.querySelector('.quantidade');
                const quantidade = parseInt(quantidadeInput?.value) || 1;

                // Verificar se já existe
                const itemExistente = this.itens.find(item => item.produto_id === produtoId);
                
                if(itemExistente) {
                    itemExistente.quantidade += quantidade;
                } else {
                    this.itens.push({
                        produto_id: produtoId,
                        quantidade: quantidade
                    });
                }

                this.atualizarResumo();
                this.mostrarControlesQuantidade(card);
            }

            removerProduto(produtoId) {
                this.itens = this.itens.filter(item => item.produto_id !== produtoId);
                this.atualizarResumo();
                
                // Esconder controles de quantidade
                const card = document.querySelector(`[data-produto-id="${produtoId}"]`);
                this.esconderControlesQuantidade(card);
            }

            mostrarControlesQuantidade(card) {
                const controles = card.querySelector('.quantidade-control');
                const btnAumentar = card.querySelector('.btn-aumentar');
                const btnDiminuir = card.querySelector('.btn-diminuir');
                const inputQuantidade = card.querySelector('.quantidade');

                controles.style.display = 'flex';
                card.classList.add('selecionado');

                // Bind eventos dos botões
                btnAumentar.onclick = () => {
                    inputQuantidade.value = parseInt(inputQuantidade.value) + 1;
                    this.atualizarQuantidade(parseInt(card.dataset.produtoId), parseInt(inputQuantidade.value));
                };

                btnDiminuir.onclick = () => {
                    if(parseInt(inputQuantidade.value) > 1) {
                        inputQuantidade.value = parseInt(inputQuantidade.value) - 1;
                        this.atualizarQuantidade(parseInt(card.dataset.produtoId), parseInt(inputQuantidade.value));
                    }
                };

                inputQuantidade.onchange = () => {
                    this.atualizarQuantidade(parseInt(card.dataset.produtoId), parseInt(inputQuantidade.value));
                };
            }

            esconderControlesQuantidade(card) {
                const controles = card.querySelector('.quantidade-control');
                controles.style.display = 'none';
                card.classList.remove('selecionado');
            }

            atualizarQuantidade(produtoId, quantidade) {
                const item = this.itens.find(item => item.produto_id === produtoId);
                if(item) {
                    item.quantidade = quantidade;
                    this.atualizarResumo();
                }
            }

            atualizarResumo() {
                const itensLista = document.getElementById('itens-lista');
                const totalElement = document.getElementById('total-venda');
                const formaPagamentoId = document.getElementById('forma_pagamento').value;

                // Calcular total
                let total = 0;
                this.itens.forEach(item => {
                    const produto = this.produtos[item.produto_id];
                    if(produto) {
                        total += produto.preco * item.quantidade;
                    }
                });

                // Aplicar taxa
                if(formaPagamentoId && this.formasPagamento[formaPagamentoId]) {
                    const taxa = this.formasPagamento[formaPagamentoId].taxa;
                    total += total * (taxa / 100);
                }

                // Atualizar lista de itens
                if(this.itens.length === 0) {
                    itensLista.innerHTML = '<div style="text-align: center; color: #666; padding: 2rem;">Nenhum produto selecionado</div>';
                } else {
                    itensLista.innerHTML = this.itens.map(item => {
                        const produto = this.produtos[item.produto_id];
                        const subtotal = produto.preco * item.quantidade;
                        return `
                            <div class="item-venda">
                                <div class="item-info">
                                    <div class="item-nome">${produto.nome}</div>
                                    <div class="item-detalhes">
                                        ${item.quantidade} x R$ ${produto.preco.toFixed(2)}
                                    </div>
                                </div>
                                <div>
                                    R$ ${subtotal.toFixed(2)}
                                    <button type="button" class="btn-remover" data-produto-id="${item.produto_id}">×</button>
                                </div>
                            </div>
                        `;
                    }).join('');
                }

                // Atualizar campos hidden do formulário
                this.atualizarFormulario();

                // Atualizar total
                totalElement.textContent = `Total: R$ ${total.toFixed(2)}`;
            }

            atualizarFormulario() {
                const form = document.getElementById('form-venda');
                
                // Remover inputs antigos
                document.querySelectorAll('input[name="itens[]"]').forEach(input => input.remove());
                
                // Adicionar novos inputs
                this.itens.forEach(item => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'itens[]';
                    input.value = JSON.stringify(item);
                    form.appendChild(input);
                });
            }
        }

        // Inicializar quando o DOM estiver carregado
        document.addEventListener('DOMContentLoaded', () => {
            new GerenciadorVenda();
        });
    </script>
</body>
</html>