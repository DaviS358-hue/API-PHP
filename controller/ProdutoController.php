<?php

namespace controller;

use Exception\DBException;
use Exception\NullResultException;
use InvalidArgumentException;

use model\Entity\Produto;
use service\Service;

class ProdutoController
{
    private static Service $service;

    public function __construct(Service $service)
    {
        self::$service = $service;
    }

    /**
     * @param int $id
     * @return void
     */
    public static function findById(int $id): void
    {
        try {
            $result = self::$service->findById($id);
            http_response_code(200);
            echo json_encode($result);
        } catch (InvalidArgumentException|NullResultException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function findByUniqueSignature(string $signature): void
    {
        try {
            $result = self::$service->findByUniqueSignature($signature);
            http_response_code(200);
            echo json_encode($result);
        } catch (InvalidArgumentException|NullResultException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * @param array $dados
     * @return void
     */
    public static function insert(array $dados): void
    {
        try {
            $produto = new Produto($dados["nome"], $dados["descricao"],null, $dados["preco"]);
            $categoriaId = $dados["categoria_id"];
            $result = self::$service->insert($produto, ['categoria_id' => $categoriaId]);
            http_response_code(201);
            echo json_encode(['message' => 'Record inserted successfully.', 'id' => $result]);
        } catch (InvalidArgumentException|NullResultException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * @param int $id
     * @return void
     */
    public static function delete(int $id): void
    {
        try {
            $result = self::$service->delete($id);
            http_response_code(200);
            echo json_encode(['message' => 'Record deleted successfully.', 'result' => $result]);
        } catch (InvalidArgumentException|NullResultException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

}