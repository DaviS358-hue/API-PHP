<?php

namespace controller;

use Exception\DBException;
use Exception\NullResultException;
use InvalidArgumentException;
use service\ServiceOtherTables;

class PedidoController
{
    private ServiceOtherTables $service;

    public function __construct(ServiceOtherTables $service)
    {
        $this->service = $service;
    }

    public function findById(int $id): void
    {
        try {
            $pedido = $this->service->findById($id);
            http_response_code(200);
            echo json_encode($pedido);
        } catch (InvalidArgumentException|NullResultException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function insert(array $dados): void
    {
        try {
            $id = $this->service->insert($dados);
            http_response_code(201);
            echo json_encode(['message' => 'Pedido inserido com sucesso.', 'id' => $id]);
        } catch (InvalidArgumentException|NullResultException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}