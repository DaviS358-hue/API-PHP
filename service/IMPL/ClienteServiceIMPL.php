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


    public function findById(int $id): Cliente
    {
        if ($id <= 0 || empty($id)) {
            throw new InvalidArgumentException("Invalid ID.",400);
        }
        $result = $this->DAOUser->findById($id);
        if (!$result) {
            throw new NullResultException("User not found.",404);
        }
        return new Cliente($result['nome'], $result['email'],$result['senha'] ,$result['cidade'], $result['estado'], $result['telefone'], $result['id']);
    }

    public function findByEmail(string $email, string $password): Cliente
    {
        if (empty($email) || empty($password)) {
            throw new InvalidArgumentException("Email and password cannot be empty.",400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email format.",422);
        }
        $result = $this->DAOUser->findByEmail($email);
        if (!$result) {
            throw new NullResultException("User not found.",404);
        }
        // Verify the password (assuming you have a method to do this)
        if (!password_verify($password, $result['senha'])) {
            throw new InvalidArgumentException("Invalid password.",401);
        }
        return  new Cliente($result['nome'], $result['email'],$result['senha'] ,$result['cidade'], $result['estado'], $result['telefone'], $result['id']);

    }

    public function insert(Cliente $user): int
    {
        if (empty($user->getNome()) || empty($user->getEmail()) ||empty($user->getSenha()) || empty($user->getCidade()) || empty($user->getEstado()) || empty($user->getTelefone())) {
            throw new InvalidArgumentException("All fields are required.",400);
        }

        if (!filter_var($user->getEmail(), FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email format.",422);
        }
        $user->setSenha(password_hash($user->getSenha(), PASSWORD_DEFAULT)); // Hash the password before storing it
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