<?php

namespace controller;

use Exception\NullResultException;
use InvalidArgumentException;
use service\ClienteService;

class ClienteController{

    private static ClienteService $clienteService;

    public function __construct(ClienteService $clienteService)
    {
        self::$clienteService = $clienteService;
    }

    public static function findById(int $id) : void
    {
        try {
            $result = self::$clienteService->findById($id);
                http_response_code(200);
                echo json_encode($result);
        } catch (NullResultException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }catch (InvalidArgumentException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function findByEmail(string $email) : void
    {
        try {
            $result = self::$clienteService->findByEmail($email);
            http_response_code(200);
            echo json_encode($result);
        } catch (InvalidArgumentException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        } catch (NullResultException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}