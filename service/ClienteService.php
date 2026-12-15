<?php

namespace service;

use Entity\Cliente;

interface ClienteService
{
    public function findById(int $id) : ?array;
    public function login(string $email, string $password) : Cliente;
    public function insert(Cliente $user) : int;
    public function update(Cliente $user) : bool;
    public function delete(int $id) : bool;
}