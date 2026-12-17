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
            $sql = 'SELECT 
                        c.id AS categoria_id,
                        c.nome AS categoria_nome,
                        p.id AS produto_id,
                        p.nome AS produto_nome,
                        p.descricao,
                        p.preco
                    FROM categoria c
                    LEFT JOIN produto_categoria pc ON pc.categoria_id = c.id
                    LEFT JOIN produto p ON p.id = pc.produto_id AND p.is_active = 1
                    WHERE c.id = :id';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($rows)) {
                return null;
            }

            $categoria = [
                'id'       => (int) $rows[0]['categoria_id'],
                'nome'     => $rows[0]['categoria_nome'],
                'produtos' => [],
            ];

            foreach ($rows as $row) {
                if ($row['produto_id'] !== null) {
                    $categoria['produtos'][] = [
                        'id'        => (int) $row['produto_id'],
                        'nome'      => $row['produto_nome'],
                        'descricao' => $row['descricao'],
                        'preco'     => (float) $row['preco'],
                    ];
                }
            }

            return $categoria;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function findByUniqueSignature(string $word): ?array
    {
        try {
            $sql = 'SELECT 
                        c.id AS categoria_id,
                        c.nome AS categoria_nome,
                        p.id AS produto_id,
                        p.nome AS produto_nome,
                        p.descricao,
                        p.preco
                    FROM categoria c
                    LEFT JOIN produto_categoria pc ON pc.categoria_id = c.id
                    LEFT JOIN produto p ON p.id = pc.produto_id AND p.is_active = 1
                    WHERE c.nome = :word';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':word', $word, PDO::PARAM_STR);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($rows)) {
                return null;
            }

            $categoria = [
                'id'       => (int) $rows[0]['categoria_id'],
                'nome'     => $rows[0]['categoria_nome'],
                'produtos' => [],
            ];

            foreach ($rows as $row) {
                if ($row['produto_id'] !== null) {
                    $categoria['produtos'][] = [
                        'id'        => (int) $row['produto_id'],
                        'nome'      => $row['produto_nome'],
                        'descricao' => $row['descricao'],
                        'preco'     => (float) $row['preco'],
                    ];
                }
            }

            return $categoria;
        } catch (PDOException $e) {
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