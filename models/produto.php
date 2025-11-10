<?php
class Produto {
    private $conn;
    private $table = "produtos";

    public $id;
    public $nome;
    public $preco;
    public $categoria;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Listar todos os produtos
    public function listar() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Buscar produto por ID
    public function buscarPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->id = $row['id'];
            $this->nome = $row['nome'];
            $this->preco = $row['preco'];
            $this->categoria = $row['categoria'];
            return true;
        }
        return false;
    }

    // Criar novo produto
    public function criar() {
        $query = "INSERT INTO " . $this->table . " 
                 SET nome=:nome, preco=:preco, categoria=:categoria";

        $stmt = $this->conn->prepare($query);

        // Limpar dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->preco = htmlspecialchars(strip_tags($this->preco));
        $this->categoria = htmlspecialchars(strip_tags($this->categoria));

        // Vincular parâmetros
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":categoria", $this->categoria);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Atualizar produto
    public function atualizar() {
        $query = "UPDATE " . $this->table . " 
                 SET nome=:nome, preco=:preco, categoria=:categoria 
                 WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Limpar dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->preco = htmlspecialchars(strip_tags($this->preco));
        $this->categoria = htmlspecialchars(strip_tags($this->categoria));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Vincular parâmetros
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":categoria", $this->categoria);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Excluir produto
    public function excluir() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>