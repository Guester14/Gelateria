<?php
session_start();
include '../../includes/database.php';

if(!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: ../login.php');
    exit;
}

$venda_id = $_GET['id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes da Venda - Dolce Velluto Admin</title>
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
                    <h1>Detalhes da Venda #<?php echo $venda_id; ?></h1>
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
        <div style="background: var(--creme); padding: 2rem; border-radius: 10px; text-align: center;">
            <h2>Detalhes da Venda</h2>
            <p>Visualizando detalhes da venda #<?php echo $venda_id; ?></p>
            <p>Esta funcionalidade será implementada em breve com o banco de dados real!</p>
        </div>
    </main>
</body>
</html>