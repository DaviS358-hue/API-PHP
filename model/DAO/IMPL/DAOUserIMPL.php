<?php

namespace model\DAO\IMPL;

use InvalidArgumentException;
use model\DAO\DAO;




use Exception\DBException;
use model\Entity\Cliente;
use PDO;
use PDOException;

class DAOUserIMPL implements DAO
{
    private PDO $conn;

    /**
     * @param PDO $conn
     */
    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }


    public function findById(int $id): ?array
    {
        try {
            $sql = 'SELECT * FROM clientes WHERE id = :id AND is_active = 1';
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

    public function FindByUniqueSignature(string $word): ?array
    {
        try {
            $sql = 'SELECT * FROM clientes WHERE email = :email AND is_active = 1';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':email', $word, PDO::PARAM_STR);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function insert(object $dados, ?array $secondTableData = null): int
    {
        if (!$dados instanceof Cliente) {
            throw new InvalidArgumentException("Invalid user type. Expected instance of Cliente.", 500);
        }
        try {
            $this->conn->beginTransaction();
            $sql = "INSERT INTO clientes (nome, email,senha, cidade, estado, telefone) 
        VALUES (:nome, :email, :senha, :cidade, :estado, :telefone)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nome'     => $dados->getNome(),
                ':email'    => $dados->getEmail(),
                ':senha'    => $dados->getSenha(),
                ':cidade'   => $dados->getCidade(),
                ':estado'   => $dados->getEstado(),
                ':telefone' => $dados->getTelefone(),
            ]);


            $dados->setId( (int) $this->conn->lastInsertId());
            $this->conn->commit();
            return $dados->getId();
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500,$e->getCode());
        }
    }

    public function update(array $user): bool
    {
        // TODO: Implement update() method.
    }

    //todo
    //provavelmente irei adicionar novos elementods na tebela dele, me obrigando a mudar esse método
    public function delete(int $id): bool
    {
        try {
            $this->conn->beginTransaction();
            $sql = 'UPDATE clientes SET is_active = 0 WHERE id = :id AND is_active = 1';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() === 0) {
                $this->conn->rollBack(); // Encerra a transação aberta
                return false; // ID não existe ou já estava deletado
            }

            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500, $e->getCode());
        }
    }
}