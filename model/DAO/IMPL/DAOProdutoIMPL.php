<?php

namespace model\DAO\IMPL;

use Exception\DBException;
use InvalidArgumentException;
use model\DAO\DAO;
use model\Entity\Produto;
use PDO;
use PDOException;

class DAOProdutoIMPL implements DAO
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }


    public function findById(int $id): ?array
    {
        try {
            $sql = 'SELECT 
    p.id,
    p.nome,
    p.descricao,
    p.preco,
    c.id AS categoria_id,
    c.nome AS categoria_nome
FROM produto p
INNER JOIN produto_categoria pc ON pc.produto_id = p.id
INNER JOIN categoria c ON c.id = pc.categoria_id
WHERE p.id = :id AND p.is_active = 1';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function findByUniqueSignature(string $word): array
    {
        try {
            $sql = 'SELECT 
    p.id,
    p.nome,
    p.descricao,
    p.preco,
    c.id AS categoria_id,
    c.nome AS categoria_nome
FROM produto p
INNER JOIN produto_categoria pc ON pc.produto_id = p.id
INNER JOIN categoria c ON c.id = pc.categoria_id
WHERE p.nome = :word AND p.is_active = 1';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':word', $word, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function insert(object $dados, ?array $secondTableData = null): int
    {
        if (!$dados instanceof Produto) {
            throw new InvalidArgumentException("Invalid dados type. Expected instance of Produto.", 500);
        }
        try {
            $this->conn->beginTransaction();
        $sql = 'INSERT INTO produto (nome, preco, descricao) VALUES (:nome, :preco, :descricao)';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':nome', $dados->getNome(), PDO::PARAM_STR);
            $stmt->bindValue(':preco', $dados->getPreco(), PDO::PARAM_STR);
            $stmt->bindValue(':descricao', $dados->getDescricao(), PDO::PARAM_STR);
            $stmt->execute();
            $dados->setId((int)$this->conn->lastInsertId());
           $this->TableProdutoCategoria((int)$dados->getId(), (int)$secondTableData['categoria_id']);
            $this->conn->commit();
            return (int)$dados->getId();

        }catch (PDOException $e){
            $this->conn->rollBack();
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function update(array $dados): bool
    {
        try {

        }catch (PDOException $e){
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function delete(int $id): bool
    {
        try {
            $sql = 'UPDATE produto SET is_active = 0 WHERE id = :id AND is_active = 1';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500, $e->getCode());
        }
    }

    private function TableProdutoCategoria(int $idProduto, int $idCategoria): void
    {
        try {
            $sql = 'INSERT INTO produto_categoria (produto_id, categoria_id) VALUES (:id_produto, :id_categoria)';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id_produto', $idProduto, PDO::PARAM_INT);
            $stmt->bindValue(':id_categoria', $idCategoria, PDO::PARAM_INT);
            $stmt->execute();
        }catch (PDOException $e){
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }



}