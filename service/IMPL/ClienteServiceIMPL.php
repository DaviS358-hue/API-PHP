<?php

namespace service\IMPL;

use InvalidArgumentException;
use model\DAO\DAOUser;
use model\Entity\Cliente;
use Exception\NullResultException;
use service\ClienteService;

class ClienteServiceIMPL implements ClienteService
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
        if ($id <= 0 || empty($id)) {
            throw new InvalidArgumentException("Invalid ID.",400);
        }
        $result = $this->DAOUser->findById($id);
        if (!$result) {
            throw new NullResultException("User not found.",404);
        }
        return $result;
    }

    public function findByEmail(string $email): Cliente
    {
        if (empty($email)) {
            throw new InvalidArgumentException("Email cannot be empty.",400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email format.",422);
        }
        $result = $this->DAOUser->findByEmail($email);
        if (!$result) {
            throw new NullResultException("User not found.",404);
        }
        return  new Cliente($result['nome'], $result['email'], $result['cidade'], $result['estado'], $result['telefone'], $result['id']);

    }

    public function insert(Cliente $user): int
    {
        if (empty($user->getNome()) || empty($user->getEmail()) || empty($user->getCidade()) || empty($user->getEstado()) || empty($user->getTelefone())) {
            throw new InvalidArgumentException("All fields are required.",400);
        }

        if (!filter_var($user->getEmail(), FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email format.",422);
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
                throw new InvalidArgumentException("Invalid ID.",400);
            }
            if (empty($id)){
                throw new InvalidArgumentException("ID cannot be empty.",400);
            }
            if (!$this->DAOUser->delete($id)) {
                throw new NullResultException("User not found.",404);
            }

            // o delete foi bem-sucedido, então retornamos true
            return true;

    }
}