<?php

namespace model\DAO\IMPL;

use Exception\DBException;
use model\DAO\DAO;
use model\Entity\Pedido;
use PDO;
use PDOException;

class DAOPedidoIMPL implements DAO
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function findById(int $id): ?array
    {
        try {
            $sql = $sql = "SELECT "
                . "c.id AS cliente_id, "
                . "c.nome AS cliente_nome, "
                . "pr.id AS produto_id, "
                . "pr.nome AS produto_nome, "
                . "pp.quantidade, "
                . "pp.preco_unitario, "
                . "p.total AS total "
                . "FROM pedidos p "
                . "INNER JOIN clientes c ON c.id = p.cliente_id "
                . "INNER JOIN pedido_produto pp ON pp.pedido_id = p.id "
                . "INNER JOIN produto pr ON pr.id = pp.produto_id "
                . "WHERE p.id = :id";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function findByUniqueSignature(string $word): ?array
    {
        return null;
    }

    public function insert(object $dados, ?array $secondTableData = null): int
    {
        if (!$dados instanceof Pedido) {
            throw new \InvalidArgumentException("Invalid dados type. Expected instance of Pedido.", 500);
        }
        try {
            $this->conn->beginTransaction();

            $sql = "INSERT INTO pedidos (cliente_id,data_pedido, total) VALUES (:cliente_id,:data_pedido, :total)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':cliente_id', $dados->getClienteId(), PDO::PARAM_INT);
            $stmt->bindValue(':data_pedido', $dados->getDataPedido()->format('Y-m-d H:i:s'), PDO::PARAM_STR);
            $stmt->bindValue(':total', $dados->getTotal(), PDO::PARAM_STR);
            $stmt->execute();

            $pedidoId = (int) $this->conn->lastInsertId();

            foreach ($dados->getItens() as $item) {
                $this->InsertPedidoProduto(
                    $pedidoId,
                    (int) $item['produto_id'],
                    (int) $item['quantidade'],
                    (float) $item['preco_unitario']
                );
            }

            $this->conn->commit();
            return $pedidoId;
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function update(array $dados): bool
    {
        try {
            return false;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    public function delete(int $id): bool
    {
        try {
            return false;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }

    private function InsertPedidoProduto(int $pedidoId, int $produtoId, int $quantidade, float $precoUnitario): void
    {
        try {
            $sql = "INSERT INTO pedido_produto (pedido_id, produto_id, quantidade, preco_unitario) "
                . "VALUES (:pedido_id, :produto_id, :quantidade, :preco_unitario)";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':pedido_id', $pedidoId, PDO::PARAM_INT);
            $stmt->bindValue(':produto_id', $produtoId, PDO::PARAM_INT);
            $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);
            $stmt->bindValue(':preco_unitario', $precoUnitario, PDO::PARAM_STR);
            $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new DBException($e->getMessage(), 500);
        }
    }
}