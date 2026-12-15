<?php

namespace service;

use model\Entity\Cliente;

interface ClienteService
{
    public function findById(int $id) : ?array;
    public function findByEmail(string $email) : Cliente;
    public function insert(Cliente $user) : int;
    public function update(Cliente $user) : bool;
    public function delete(int $id) : bool;
}