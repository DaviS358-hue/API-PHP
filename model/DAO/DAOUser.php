<?php

namespace model\DAO;

use model\Entity\Cliente;

;

interface DAOUser
{

    public function findById(int $id) : ?array;
    public function findByEmail(string $email);
    public function insert(Cliente $user) : int;
    public function update(Cliente $user) : bool;
    public function delete(int $id) : bool;


}