<?php

namespace model\DAO\IMPL;

use Exception\DBException;
use model\DAO\DAO;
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
            $sql = 'SELECT * FROM produtos WHERE id = :id';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ?: null;
        }catch (PDOException $e){
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function findByNameOrEmail(string $word): array
    {
        try {
            $sql = 'SELECT * FROM produtos WHERE nome LIKE :word';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':word', $word, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch (PDOException $e){
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function insert(array $dados): int
    {
        try {
            $this->conn->beginTransaction();
        $sql = 'INSERT INTO produtos (nome, preco, descricao) VALUES (:nome, :preco, :descricao)';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
            $stmt->bindValue(':preco', $dados['preco'], PDO::PARAM_STR);
            $stmt->bindValue(':descricao', $dados['descricao'], PDO::PARAM_STR);
            $stmt->execute();
           $this->TableProdutoCategoria((int)$this->conn->lastInsertId(), (int)$dados['id_categoria']);
            $this->conn->commit();
            return (int)$this->conn->lastInsertId();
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
            $this->conn->beginTransaction();
            $sql = 'DELETE FROM produtos WHERE id = :id';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            if ($stmt->rowCount() === 0) {
                return false;
            }
            $this->conn->commit();
            return true;
        }catch (PDOException $e){
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500, $e->getCode());
        }
    }

    private function TableProdutoCategoria(int $idProduto, int $idCategoria): void
    {
        try {
            $sql = 'INSERT INTO produto_categoria (id_produto, id_categoria) VALUES (:id_produto, :id_categoria)';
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