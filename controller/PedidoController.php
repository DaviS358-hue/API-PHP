<?php

namespace controller;

use DateTime;
use Exception\DBException;
use Exception\NullResultException;
use InvalidArgumentException;
use model\Entity\Pedido;
use model\Entity\Produto;
use service\Service;

class PedidoController
{
    private Service $service;

    public function __construct(Service $service)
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
            $pedido = new Pedido($dados['cliente_id'], new DateTime($dados['data_pedido']),[] ,null);

            $pedido->setItens($dados['itens']);
            $id = $this->service->insert($pedido);
            http_response_code(201);
            echo json_encode(['message' => 'Pedido inserido com sucesso.', 'id' => $id]);
        } catch (InvalidArgumentException|NullResultException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}