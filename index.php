<?php
// Incluir configurações
include_once 'config/conexao.php';
include_once 'models/Produto.php';
include_once 'controllers/ProdutoController.php';

// Criar controller passando a conexão
$produtoController = new ProdutoController($conexao);

// Roteamento
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

switch($action) {
    case 'listar':
        $produtoController->listar();
        break;
    case 'criar':  // ← ESTE É O ACTION QUE DEVE CHAMAR O MÉTODO CRIAR
        $produtoController->criar();
        break;
    case 'editar':
        $produtoController->editar();
        break;
    case 'excluir':
        $produtoController->excluir();
        break;
    default:
        $produtoController->listar();
        break;
}
?>