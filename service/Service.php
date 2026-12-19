<?php

namespace service;

interface Service
{
    public function findById(int $id) : object;
    public function insert(object $dados, ?array $additionalData = null) : int;

    public function findByUniqueSignature(string $signature , ?string $secondSignature = null) : object;
    public function update(array $dados) : bool;
    public function delete(int $id) : bool;
}