<?php

namespace service;

interface ServiceOtherTables
{
    public function findById(int $id) : object;
    public function insert(array $dados) : int;

    public function findByNome(string $nome) : object;
    public function update(array $dados) : bool;
    public function delete(int $id) : bool;
}