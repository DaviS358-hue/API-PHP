<?php

namespace model\DAO\IMPL;

use model\DAO\DAOUser;
use Exception;
use model\Entity\Cliente;
use Exception\DBException;
use PDO;
use PDOException;

class DAOUserIMPL implements DAOUser
{
    private PDO $conn;

    /**
     * @param PDO $conn
     */
    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }


    public function findById(int $id) : ?array
    {
        try {
            $sql = 'SELECT * FROM clientes WHERE id = :id';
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

    public function FindByEmail(string $email)
    {
        try {
            $sql = 'SELECT * FROM clientes WHERE email = :email';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }catch (PDOException $e){
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function insert(Cliente $user): int
    {
        try {
            $this->conn->beginTransaction();
            $sql = "INSERT INTO clientes (nome, email,senha, cidade, estado, telefone) 
        VALUES (:nome, :email, :senha, :cidade, :estado, :telefone)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nome'     => $user->getNome(),
                ':email'    => $user->getEmail(),
                ':senha'    => $user->getSenha(),
                ':cidade'   => $user->getCidade(),
                ':estado'   => $user->getEstado(),
                ':telefone' => $user->getTelefone(),
            ]);


            $user->setId((int) $this->conn->lastInsertId());
            $this->conn->commit();
            return $user->getId();
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500,$e->getCode());
        }
    }

    public function update(Cliente $user): bool
    {
        // TODO: Implement update() method.
    }

    public function delete(int $id): bool
    {
        try {
            $this->conn->beginTransaction();
            $sql = 'DELETE FROM clientes WHERE id = :id';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            if ($stmt->rowCount() === 0) {
                return false; // No rows affected, meaning the ID did not exist
            }
            $this->conn->commit();
            return true;
        }catch (PDOException $e){
            $this->conn->rollBack();
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }
}