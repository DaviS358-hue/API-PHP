<?php

namespace service;

use model\Entity\Cliente;

interface ClienteService
{
    public function findById(int $id) : Cliente;
    public function findByEmail(string $email, string $password) : Cliente;
    public function insert(Cliente $user) : int;
    public function update(Cliente $user) : bool;
    public function delete(int $id) : bool;
}