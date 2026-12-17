<?php

namespace model\DAO\IMPL;


use Exception\DBException;
use model\DAO\DAO;
use PDO;
use PDOException;

class DAOCategoryIMPL implements DAO
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function findById(int $id): ?array
    {
        try {
            $sql = 'SELECT p.*
                    FROM produto p
                            INNER JOIN produto_categoria pc ON p.id = pc.produto_id
                    WHERE pc.categoria_id = :id;';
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

    public function findByUniqueSignature(string $word): ?array
    {
        try {
            $sql = 'SELECT * FROM categoria WHERE nome = :word';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':word', $word, PDO::PARAM_STR);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ?: null;
        }catch (PDOException $e){
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function insert(array $dados): int
    {
        try {
            $this->conn->beginTransaction();
            $sql = 'INSERT INTO categoria (nome) VALUES (:nome)';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
            $stmt->execute();
            $id = (int)$this->conn->lastInsertId();
            $this->conn->commit();
            return $id;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log($e->getMessage());
            if ($e->getCode() === '23000') {
                throw new DBException('Category already exists', 409);
            }
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function update(array $dados): bool
    {

    }

    public function delete(int $id): bool
    {
        return null;
    }


}