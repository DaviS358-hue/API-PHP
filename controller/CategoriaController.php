<?php

namespace controller;

use Exception\DBException;
use Exception\NullResultException;
use InvalidArgumentException;
use model\DAO\DAO;
use model\service\IMPL\ServiceCategoriaIMPL;
use service\ServiceOtherTables;

class CategoriaController
{
    private static ServiceOtherTables $serviceOtherTables;

    public function __construct(ServiceOtherTables $serviceOtherTables)
    {
        self::$serviceOtherTables = $serviceOtherTables;
    }

    public static function findById(int $id): void
    {
        try {
            $result = self::$serviceOtherTables->findById($id);
            http_response_code(200);
            echo json_encode($result);
        } catch (NullResultException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        } catch (InvalidArgumentException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        } catch (DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function findByNome(string $nome): void
    {
        try {
            $result = self::$serviceOtherTables->findByNome($nome);
            http_response_code(200);
            echo json_encode($result);
        } catch (NullResultException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        } catch (InvalidArgumentException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        } catch (DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public static function insert(array $data): void
    {
        try {

            $result = self::$serviceOtherTables->insert($data);
            http_response_code(201);
            echo json_encode(['message' => 'Category created successfully.', 'id' => $result]);
        } catch (InvalidArgumentException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        } catch (DBException $e) {

            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }

    }


}