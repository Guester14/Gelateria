<?php
session_start();
include '../includes/database.php';

// Verificar se está logado
if(!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: login.php');
    exit;
}

// Estatísticas (simuladas por enquanto)
$totalVendas = 15420.50;
$vendasHoje = 3;
$produtosValidade = 2;
$vendasPendentes = 1;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Dolce Velluto Admin</title>
    <link rel="stylesheet" href="../css/style.css">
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: var(--creme);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 3px 10px var(--sombra);
            text-align: center;
            border-left: 4px solid var(--dourado);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--bordo);
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: var(--texto);
            font-size: 0.9rem;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .action-btn {
            background: var(--bordo);
            color: var(--creme);
            padding: 1rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            font-weight: 500;
            transition: all 0.3s ease;
            display: block;
        }
        
        .action-btn:hover {
            background: var(--bordo-escuro);
            transform: translateY(-2px);
        }
        
        .alertas {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 2rem;
        }
        
        .alertas h3 {
            color: #856404;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <div>
                    <h1>Painel Administrativo</h1>
                    <p>Bem-vindo, <?php echo $_SESSION['admin_nome']; ?>!</p>
                </div>
                <nav>
                    <ul>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="vendas/registrar.php">Registrar Vendas</a></li>
                        <li><a href="vendas/listar.php">Ver Vendas</a></li>
                        <li><a href="produtos/validade.php">Validade</a></li>
                        <li><a href="pagamentos/configurar.php">Pagamentos</a></li>
                        <li><a href="logout.php">Sair</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- Estatísticas -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-number"><?php echo $vendasHoje; ?></div>
                <div class="stat-label">Vendas Hoje</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $produtosValidade; ?></div>
                <div class="stat-label">Produtos com Validade</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $vendasPendentes; ?></div>
                <div class="stat-label">Vendas Pendentes</div>
            </div>
        </div>
    

        <!-- Ações Rápidas -->
        <div class="quick-actions">
            <a href="vendas/registrar.php" class="action-btn">
                Nova Venda
            </a>
            <a href="vendas/listar.php" class="action-btn">
                Ver Vendas
            </a>
            <a href="produtos/validade.php" class="action-btn">
                Validade
            </a>
            <a href="pagamentos/configurar.php" class="action-btn">
                Pagamentos
            </a>
        </div>
    </main>
</body>
</html>