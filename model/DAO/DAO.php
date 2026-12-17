<?php

namespace model\DAO;
interface DAO
{
    public function findById(int $id) : ?array;
    public function findByUniqueSignature(string $word) : ?array;
    public function insert(array $dados) : int;
    public function update(array $dados) : bool;
    public function delete(int $id) : bool;
}