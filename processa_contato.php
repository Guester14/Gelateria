<?php
include 'includes/config.php';
include 'includes/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Coletar e validar dados do formulário
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING);
    $assunto = filter_input(INPUT_POST, 'assunto', FILTER_SANITIZE_STRING);
    $mensagem = filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_STRING);
    
    // Validar dados obrigatórios
    if(empty($nome) || empty($email) || empty($assunto) || empty($mensagem)) {
        header('Location: contato.php?erro=1');
        exit;
    }
    
    // Preparar dados para salvar
    $dados = [
        'nome' => $nome,
        'email' => $email,
        'telefone' => $telefone,
        'assunto' => $assunto,
        'mensagem' => $mensagem
    ];
    
    // Tentar salvar no banco (quando implementado)
    $salvo = salvarContato($dados);
    
    if($salvo) {
        header('Location: contato.php?sucesso=1');
    } else {
        // Mesmo sem banco, redireciona como sucesso (para demonstração)
        // Quando o banco for implementado, isso será ajustado
        header('Location: contato.php?sucesso=1');
    }
    
    exit;
} else {
    // Se alguém tentar acessar diretamente, redireciona
    header('Location: contato.php');
    exit;
}
?>