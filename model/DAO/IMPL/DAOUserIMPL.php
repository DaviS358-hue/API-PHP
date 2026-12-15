<?php

namespace DAO\IMPL;
require_once __DIR__ . "/../../DAO/DAOUser.php";
use DAO\DAOUser;
use Exception;
use Entity\Cliente;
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
            throw new Exception\DBException($e->getMessage(), 500);
        }
    }

    public function FindByEmail(string $email)
    {
        try {
            $sql = 'SELECT * FROM clientes WHERE email = :email';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $email, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }catch (PDOException $e){
            error_log($e->getMessage());
            throw new Exception\DBException($e->getMessage(), 500);
        }
    }

    public function insert(Cliente $user): int
    {
        try {
            $this->conn->beginTransaction();
            $sql = "INSERT INTO clientes (nome, email, cidade, estado, telefone) 
        VALUES (:nome, :email, :cidade, :estado, :telefone)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nome'     => $user->getNome(),
                ':email'    => $user->getEmail(),
                ':cidade'   => $user->getCidade(),
                ':estado'   => $user->getEstado(),
                ':telefone' => $user->getTelefone(),
            ]);


            $user->setId((int) $this->conn->lastInsertId());
            return $user->getId();
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log($e->getMessage());
            throw new Exception\DBException($e->getMessage(), 500);
        }
    }

    public function update(Cliente $user): bool
    {
        // TODO: Implement update() method.
    }

    public function delete(int $id): bool
    {
        try {
            $sql = 'DELETE FROM clientes WHERE id = :id';
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            if ($stmt->rowCount() === 0) {
                return false; // No rows affected, meaning the ID did not exist
            }
            return true;
        }catch (PDOException $e){
            error_log($e->getMessage());
            throw new Exception\DBException($e->getMessage(), 500);
        }
    }
}