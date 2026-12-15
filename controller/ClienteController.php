<?php

namespace controller;

use Exception\NullResultExcepition;
use service\ClienteService;

class ClienteController{

    private static ClienteService $clienteService;

    public function __construct(ClienteService $clienteService)
    {
        self::$clienteService = $clienteService;
    }

    public static function findById(int $id)
    {
        try {
            $result = self::$clienteService->findById($id);
                http_response_code(200);
                echo json_encode($result);
        } catch (NullResultExcepition $e) {
            http_response_code(404);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

}