<?php

namespace service\IMPL;
require_once __DIR__ . "/../../Exception/NullResultException.php";
use DAO\DAOUser;
use Entity\Cliente;
use Exception\NullResultExcepition;


class ClienteServiceIMPL implements \service\ClienteService
{
    private DAOUser $DAOUser;

    /**
     * @param DAOUser $DAOUser
     */
    public function __construct(DAOUser $DAOUser)
    {
        $this->DAOUser = $DAOUser;
    }


    public function findById(int $id): ?array
    {
        $result = $this->DAOUser->findById($id);
        if (!$result) {
            throw new NullResultExcepition("User not found.",404);
        }
        return $result;
    }

    public function login(string $email, string $password): Cliente
    {
        if (empty($email) || empty($password)) {
            throw new \InvalidArgumentException("Email and password cannot be empty.",400);
        }
        $result = $this->DAOUser->login($email, $password);
        if (!$result) {
            throw new NullResultExcepition("Invalid email or password.",401);
        }
        return  new Cliente($result['nome'], $result['email'], $result['cidade'], $result['estado'], $result['telefone'], $result['id']);

    }

    public function insert(Cliente $user): int
    {
        if (empty($user->getNome()) || empty($user->getEmail()) || empty($user->getCidade()) || empty($user->getEstado()) || empty($user->getTelefone())) {
            throw new \InvalidArgumentException("All fields are required.",400);
        }

        if (!filter_var($user->getEmail(), FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Invalid email format.",422);
        }
        return $this->DAOUser->insert($user);
    }

    public function update(Cliente $user): bool
    {
        // TODO: Implement update() method.
    }

    public function delete(int $id): bool
    {

            if ($id <= 0) {
                throw new \InvalidArgumentException("Invalid ID.",400);
            }
            if (!$this->DAOUser->delete($id)) {
                throw new NullResultExcepition("User not found.",404);
            }

            // o delete foi bem-sucedido, então retornamos true
            return true;

    }
}