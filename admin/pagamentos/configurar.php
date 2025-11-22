<?php
session_start();
include '../../includes/database.php';

if(!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: ../login.php');
    exit;
}

// Carregar configurações salvas (simulação sem banco)
$configuracoes = [
    'taxa_debito' => 1.5,
    'prazo_debito' => 1,
    'taxa_credito' => 3.0,
    'prazo_credito' => 30,
    'parcelas_max' => 12,
    'chave_pix' => 'dolcevelluto@email.com',
    'nome_pix' => 'Dolce Velluto Gelateria',
    'pagamento_obrigatorio' => true,
    'desconto_avista' => true,
    'desconto_avista_valor' => 5.0
];

// Verificar se há dados salvos na sessão
if(isset($_SESSION['pagamento_config'])) {
    $configuracoes = array_merge($configuracoes, $_SESSION['pagamento_config']);
}

// Processar salvamento
$sucesso = '';
$erro = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $novas_config = [
        'taxa_debito' => floatval($_POST['taxa_debito'] ?? 1.5),
        'prazo_debito' => intval($_POST['prazo_debito'] ?? 1),
        'taxa_credito' => floatval($_POST['taxa_credito'] ?? 3.0),
        'prazo_credito' => intval($_POST['prazo_credito'] ?? 30),
        'parcelas_max' => intval($_POST['parcelas_max'] ?? 12),
        'chave_pix' => trim($_POST['chave_pix'] ?? ''),
        'nome_pix' => trim($_POST['nome_pix'] ?? ''),
        'pagamento_obrigatorio' => isset($_POST['pagamento_obrigatorio']),
        'desconto_avista' => isset($_POST['desconto_avista']),
        'desconto_avista_valor' => floatval($_POST['desconto_avista_valor'] ?? 5.0)
    ];

    // Validar dados
    if(empty($novas_config['chave_pix'])) {
        $erro = "Chave Pix é obrigatória.";
    } elseif(empty($novas_config['nome_pix'])) {
        $erro = "Nome do recebedor é obrigatório.";
    } elseif($novas_config['taxa_debito'] < 0 || $novas_config['taxa_debito'] > 10) {
        $erro = "Taxa do cartão de débito deve estar entre 0% e 10%.";
    } elseif($novas_config['taxa_credito'] < 0 || $novas_config['taxa_credito'] > 10) {
        $erro = "Taxa do cartão de crédito deve estar entre 0% e 10%.";
    } else {
        // Salvar na sessão (simulação do banco)
        $_SESSION['pagamento_config'] = $novas_config;
        $configuracoes = $novas_config;
        $sucesso = "Configurações salvas com sucesso!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar Pagamentos - Dolce Velluto Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        .admin-header { background: var(--bordo); color: var(--creme); padding: 1rem 0; margin-bottom: 2rem; }
        .admin-nav { display: flex; justify-content: space-between; align-items: center; }
        .admin-nav ul { display: flex; list-style: none; gap: 1.5rem; margin: 0; padding: 0; }
        .admin-nav a { color: var(--creme); text-decoration: none; padding: 0.5rem 1rem; border-radius: 5px; transition: background 0.3s ease; }
        .admin-nav a:hover { background: rgba(255,255,255,0.1); }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <div>
                    <h1>Configurar Pagamentos</h1>
                    <p>Painel Administrativo</p>
                </div>
                <nav>
                    <ul>
                        <li><a href="../dashboard.php">Dashboard</a></li>
                        <li><a href="../vendas/registrar.php">Registrar Vendas</a></li>
                        <li><a href="../vendas/listar.php">Ver Vendas</a></li>
                        <li><a href="../produtos/validade.php">Validade</a></li>
                        <li><a href="configurar.php">Pagamentos</a></li>
                        <li><a href="../logout.php">Sair</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- Mensagens de sucesso/erro -->
        <?php if(isset($_GET['sucesso'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem; border: 1px solid #c3e6cb;">
                Configurações salvas com sucesso!
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['erro'])): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 1rem; border: 1px solid #f5c6cb;">
                <?php
                $erro_msg = "Erro ao salvar configurações. Tente novamente.";
                if($_GET['erro'] == 1) $erro_msg = "Chave Pix é obrigatória.";
                elseif($_GET['erro'] == 2) $erro_msg = "Nome do recebedor é obrigatório.";
                elseif($_GET['erro'] == 3) $erro_msg = "Taxa do cartão de débito deve estar entre 0% e 10%.";
                elseif($_GET['erro'] == 4) $erro_msg = "Taxa do cartão de crédito deve estar entre 0% e 10%.";
                echo $erro_msg;
                ?>
            </div>
        <?php endif; ?>

        <!-- Formas de Pagamento Ativas -->
        <div style="background: var(--creme); padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
            <h2 style="color: var(--bordo); margin-bottom: 1.5rem;">Formas de Pagamento Ativas</h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
                <!-- Dinheiro -->
                <div style="border: 2px solid var(--bordo); border-radius: 10px; padding: 1.5rem; background: white;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="color: var(--bordo); margin: 0;">Dinheiro</h3>
                        <span style="background: #d4edda; color: #155724; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">Ativo</span>
                    </div>
                    <div style="color: #666; font-size: 0.9rem;">
                        <p><strong>Taxa:</strong> 0%</p>
                        <p><strong>Prazo:</strong> Imediato</p>
                        <p><strong>Descrição:</strong> Pagamento em dinheiro na retirada</p>
                    </div>
                </div>

                <!-- Pix -->
                <div style="border: 2px solid var(--bordo); border-radius: 10px; padding: 1.5rem; background: white;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="color: var(--bordo); margin: 0;">Pix</h3>
                        <span style="background: #d4edda; color: #155724; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">Ativo</span>
                    </div>
                    <div style="color: #666; font-size: 0.9rem;">
                        <p><strong>Taxa:</strong> 0%</p>
                        <p><strong>Prazo:</strong> Imediato</p>
                        <p><strong>Descrição:</strong> Transferência instantânea via Pix</p>
                    </div>
                </div>

                <!-- Cartão de Débito -->
                <div style="border: 2px solid var(--bordo); border-radius: 10px; padding: 1.5rem; background: white;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="color: var(--bordo); margin: 0;">Cartão de Débito</h3>
                        <span style="background: #d4edda; color: #155724; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">Ativo</span>
                    </div>
                    <div style="color: #666; font-size: 0.9rem;">
                        <p><strong>Taxa:</strong> <?php echo $configuracoes['taxa_debito']; ?>%</p>
                        <p><strong>Prazo:</strong> <?php echo $configuracoes['prazo_debito']; ?> dia(s) útil(eis)</p>
                        <p><strong>Descrição:</strong> Pagamento com cartão de débito</p>
                    </div>
                </div>

                <!-- Cartão de Crédito -->
                <div style="border: 2px solid var(--bordo); border-radius: 10px; padding: 1.5rem; background: white;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="color: var(--bordo); margin: 0;">Cartão de Crédito</h3>
                        <span style="background: #d4edda; color: #155724; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">Ativo</span>
                    </div>
                    <div style="color: #666; font-size: 0.9rem;">
                        <p><strong>Taxa:</strong> <?php echo $configuracoes['taxa_credito']; ?>%</p>
                        <p><strong>Prazo:</strong> Até <?php echo $configuracoes['prazo_credito']; ?> dias</p>
                        <p><strong>Descrição:</strong> Parcelamento em até <?php echo $configuracoes['parcelas_max']; ?>x</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Configurações de Taxa -->
        <div style="background: var(--creme); padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
            <h2 style="color: var(--bordo); margin-bottom: 1.5rem;">Configurações de Taxa</h2>

            <form method="POST" action="processar_config.php" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                <div style="background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #ddd;">
                    <h3 style="color: var(--bordo); margin-bottom: 1rem;">Cartão de Débito</h3>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--bordo);">Taxa (%)</label>
                        <input type="number" step="0.1" min="0" max="10" value="<?php echo $configuracoes['taxa_debito']; ?>" name="taxa_debito"
                               style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--bordo);">Prazo (dias)</label>
                        <input type="number" min="0" max="30" value="<?php echo $configuracoes['prazo_debito']; ?>" name="prazo_debito"
                               style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                    </div>
                </div>

                <div style="background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #ddd;">
                    <h3 style="color: var(--bordo); margin-bottom: 1rem;">Cartão de Crédito</h3>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--bordo);">Taxa (%)</label>
                        <input type="number" step="0.1" min="0" max="10" value="<?php echo $configuracoes['taxa_credito']; ?>" name="taxa_credito"
                               style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--bordo);">Prazo Máximo (dias)</label>
                        <input type="number" min="0" max="60" value="<?php echo $configuracoes['prazo_credito']; ?>" name="prazo_credito"
                               style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--bordo);">Parcelas Máximas</label>
                        <input type="number" min="1" max="24" value="<?php echo $configuracoes['parcelas_max']; ?>" name="parcelas_max"
                               style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                    </div>
                </div>

                <div style="background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #ddd;">
                    <h3 style="color: var(--bordo); margin-bottom: 1rem;">Configurações Pix</h3>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--bordo);">Chave Pix</label>
                        <input type="text" value="<?php echo htmlspecialchars($configuracoes['chave_pix']); ?>" name="chave_pix"
                               style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--bordo);">Nome do Recebedor</label>
                        <input type="text" value="<?php echo htmlspecialchars($configuracoes['nome_pix']); ?>" name="nome_pix"
                               style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                    </div>
                </div>

                <div style="background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #ddd;">
                    <h3 style="color: var(--bordo); margin-bottom: 1rem;">Configurações Gerais</h3>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" name="pagamento_obrigatorio" <?php echo $configuracoes['pagamento_obrigatorio'] ? 'checked' : ''; ?> style="margin-right: 0.5rem;">
                            <span style="font-weight: 500; color: var(--bordo);">Pagamento obrigatório para encomendas</span>
                        </label>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" name="desconto_avista" <?php echo $configuracoes['desconto_avista'] ? 'checked' : ''; ?> style="margin-right: 0.5rem;">
                            <span style="font-weight: 500; color: var(--bordo);">Desconto para pagamento à vista</span>
                        </label>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--bordo);">Desconto à Vista (%)</label>
                        <input type="number" step="0.1" min="0" max="20" value="<?php echo $configuracoes['desconto_avista_valor']; ?>" name="desconto_avista_valor"
                               style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                    </div>
                </div>
            </form>
        </div>

        <!-- Botão Salvar -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <button type="submit" form="config-form" style="background: var(--bordo); color: var(--creme); padding: 1rem 3rem; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: all 0.3s ease;">
                Salvar Configurações
            </button>
        </div>



    <script>
        // Adicionar ID ao formulário para o botão submit funcionar
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            form.id = 'config-form';
        });
    </script>
</body>
</html>