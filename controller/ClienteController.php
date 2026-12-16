<?php

namespace controller;

use Exception\DBException;
use Exception\NullResultException;
use InvalidArgumentException;
use service\ClienteService;
use model\Entity\Cliente;

class ClienteController{

    private static ClienteService $clienteService;

    public function __construct()
    {

    }

    public static function setClienteService(ClienteService $clienteService): void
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
        }catch (DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function findByEmail(string $email, string $password) : void
    {
        try {
            $result = self::$clienteService->findByEmail($email, $password);
            http_response_code(200);
            echo json_encode($result);
        } catch (InvalidArgumentException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        } catch (NullResultException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        } catch (DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function insert(array $data) : void
    {
        try {
            $cliente = new Cliente(
                $data['nome'],
                $data['email'],
                $data['senha'],
                $data['cidade'],
                $data['estado'],
                $data['telefone']
            );
            $result = self::$clienteService->insert($cliente);
            http_response_code(201);
            echo json_encode(['message' => 'Cliente created successfully.', 'id' => $result]);
        } catch (InvalidArgumentException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }catch (DBException $e){
            if ($e->getSecondCode() === 23000) {
                http_response_code(409);
                echo json_encode(['error' => 'Email already exists.']);
            } else {
                http_response_code($e->getCode());
                echo json_encode(['error' => $e->getMessage()]);
            }
        }
    }

    public static function delete(int $id) : void
    {
        try {
            self::$clienteService->delete($id);
            http_response_code(200);
            echo json_encode(['message' => 'Cliente deleted successfully.']);
        } catch (NullResultException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        } catch (InvalidArgumentException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }catch (DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}