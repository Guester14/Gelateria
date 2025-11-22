<?php
session_start();
include '../../includes/database.php';

if(!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Validade - Dolce Velluto Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        .admin-header { background: var(--bordo); color: var(--creme); padding: 1rem 0; margin-bottom: 2rem; }
        .admin-nav { display: flex; justify-content: space-between; align-items: center; }
        .admin-nav ul { display: flex; list-style: none; gap: 1.5rem; margin: 0; padding: 0; }
        .admin-nav a { color: var(--creme); text-decoration: none; padding: 0.5rem 1rem; border-radius: 5px; transition: background 0.3s ease; }
        .admin-nav a:hover { background: rgba(255,255,255,0.1); }
    </style>
</head>
                    <style>

        .validade-container { padding: 2rem; border-radius: 10px; margin-bottom: 2rem; }
        .validade-container h2 { margin-top: 0; }

        .validade-table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        .validade-table th, .validade-table td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #ddd; }
        .validade-table th { font-weight: 600; }

        .empty-state { text-align: center; padding: 2rem; font-style: italic; }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <div>
                    <h1>Controle de Validade</h1>
                    <p>Painel Administrativo</p>
                </div>
                <nav>
                    <ul>
                        <li><a href="../dashboard.php">Dashboard</a></li>
                        <li><a href="../vendas/registrar.php">Registrar Vendas</a></li>
                        <li><a href="../vendas/listar.php">Ver Vendas</a></li>
                        <li><a href="validade.php">Validade</a></li>
                        <li><a href="../pagamentos/configurar.php">Pagamentos</a></li>
                        <li><a href="../logout.php">Sair</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="validade-container">
            <h2>Controle de Validade de Produtos</h2>

            <table class="validade-table">
                <thead>
                    <tr>
                        <th>Nome do Produto</th>
                        <th>Tipo</th>
                        <th>Fornecedor</th>
                        <th>Quantidade</th>
                        <th>Data de Produção ou Recebimento</th>
                        <th>Data de Validade</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Sem produtos -->
                </tbody>
            </table>

            <div class="empty-state">Nenhum produto cadastrado.</div>
        </div>
    </main>
</body>
</html>
