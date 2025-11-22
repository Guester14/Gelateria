<?php
session_start();
include '../../includes/database.php';

if(!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: ../login.php');
    exit;
}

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
        header('Location: configurar.php?erro=1');
        exit;
    } elseif(empty($novas_config['nome_pix'])) {
        header('Location: configurar.php?erro=2');
        exit;
    } elseif($novas_config['taxa_debito'] < 0 || $novas_config['taxa_debito'] > 10) {
        header('Location: configurar.php?erro=3');
        exit;
    } elseif($novas_config['taxa_credito'] < 0 || $novas_config['taxa_credito'] > 10) {
        header('Location: configurar.php?erro=4');
        exit;
    } else {
        // Salvar na sessão (simulação do banco)
        $_SESSION['pagamento_config'] = $novas_config;
        header('Location: configurar.php?sucesso=1');
        exit;
    }
} else {
    header('Location: configurar.php');
    exit;
}
?>
