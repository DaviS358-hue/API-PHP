<?php

namespace controller;

use Exception\DBException;
use Exception\NullResultException;
use InvalidArgumentException;
use model\DAO\DAO;
use model\Entity\Categoria;
use model\service\IMPL\ServiceCategoriaIMPL;
use service\Service;

class CategoriaController
{
    private static Service $service;

    public function __construct(Service $service)
    {
        self::$service = $service;
    }

    public static function findById(int $id): void
    {
        try {
            $result = self::$service->findById($id);
            http_response_code(200);
            echo json_encode($result);
        } catch (NullResultException|InvalidArgumentException|DBException $e) {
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
        } catch (NullResultException|InvalidArgumentException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public static function insert(array $data): void
    {
        try {
            $categoria = new Categoria(null, $data['nome']);
            $result = self::$service->insert($categoria);
            http_response_code(201);
            echo json_encode(['message' => 'Category created successfully.', 'id' => $result]);
        } catch (InvalidArgumentException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }

    }


}