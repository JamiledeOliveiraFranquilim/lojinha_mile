<?php
require_once 'models/Produto.php';

class ProdutoController {
    private $produtoModel;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->produtoModel = new Produto($db);
    }

    // Listar produtos
    public function listar() {
        $produtos = $this->produtoModel->listar();
        include 'views/listar.php';
    }

    // Criar produto
    public function criar() {
        $erro = null;
        if($_POST) {
            $this->produtoModel->nome = $_POST['nome'];
            $this->produtoModel->preco = $_POST['preco'];
            $this->produtoModel->categoria = $_POST['categoria'];

            if($this->produtoModel->criar()) {
                header("Location: index.php?action=listar&sucesso=cadastrado");
                exit();
            } else {
                $erro = "Erro ao criar produto!";
            }
        }
        include 'views/adicionar-produto.php';
    }

    // Buscar produto por ID
    public function buscarProdutoPorId($id) {
        $produtoTemp = new Produto($this->db);
        if ($produtoTemp->buscarPorId($id)) {
            return $produtoTemp;
        }
        return false;
    }

    // Atualizar produto
    public function atualizarProduto($id, $nome, $preco, $categoria) {
        $this->produtoModel->id = $id;
        $this->produtoModel->nome = $nome;
        $this->produtoModel->preco = $preco;
        $this->produtoModel->categoria = $categoria;
        return $this->produtoModel->atualizar();
    }

    // Editar produto
    public function editar() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $erro = null;
        $produto = null;
        
        if (!$id) {
            $erro = "ID não especificado";
        } else {
            $produto = $this->buscarProdutoPorId($id);
            if (!$produto) {
                $erro = "Produto não encontrado.";
            }
        }
        
        if ($_POST && !$erro) {
            $nome = $_POST['nome'];
            $preco = $_POST['preco'];
            $categoria = $_POST['categoria'];

            if ($this->atualizarProduto($id, $nome, $preco, $categoria)) {
                header("Location: index.php?action=listar&sucesso=atualizado");
                exit();
            } else {
                $erro = "Erro ao atualizar produto!";
            }
        }

        include 'views/editar-produto.php';
    }

    // Excluir produto
    public function excluir() {
        $id = isset($_GET['id']) ? $_GET['id'] : die('ID não especificado');
        
        $this->produtoModel->id = $id;
        if($this->produtoModel->excluir()) {
            header("Location: index.php?action=listar&sucesso=excluido");
            exit();
        } else {
            die("Erro ao excluir produto!");
        }
    }
}
?>