<?php

namespace controller;

use Exception\DBException;
use Exception\NullResultException;
use InvalidArgumentException;

use service\ServiceOtherTables;

class ProdutoController
{
    private static  ServiceOtherTables $service;

    public function __construct(ServiceOtherTables $service)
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

    public static function findByNome(string $nome): void
    {
        try {
            $result = self::$service->findByNome($nome);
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
            $result = self::$service->insert($dados);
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