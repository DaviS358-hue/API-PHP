<?php

namespace controller;

use Exception\DBException;
use Exception\NullResultException;
use InvalidArgumentException;
use service\ClienteService;
use model\Entity\Cliente;
use service\Service;

class ClienteController{

    private static Service $Service;

    public function __construct()
    {

    }

    public static function setClienteService(Service $Service): void
    {
        self::$Service = $Service;
    }

    /**
     * Find a client by ID.
     *
     * @param int $id The ID of the client to find.
     * @return void
     */
    public static function findById(int $id) : void
    {
        try {
            $result = self::$Service->findById($id);
                http_response_code(200);
                echo json_encode($result);
        } catch (NullResultException|InvalidArgumentException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Find a client by email and password.
     *
     * @param string $email The email of the client to find.
     * @param string $password The password of the client to find.
     * @return void
     */
    public static function findByEmail(string $email, string $password) : void
    {
        try {
            $result = self::$Service->findByUniqueSignature($email, $password);
            http_response_code(200);
            echo json_encode($result);
        } catch (InvalidArgumentException|NullResultException|DBException $e) {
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
            $result = self::$Service->insert($cliente);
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
            self::$Service->delete($id);
            http_response_code(200);
            echo json_encode(['message' => 'Cliente deleted successfully.']);
        } catch (NullResultException|InvalidArgumentException|DBException $e) {
            http_response_code($e->getCode());
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}