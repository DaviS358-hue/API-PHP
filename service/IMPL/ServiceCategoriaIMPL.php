<?php

namespace model\service\IMPL;
require_once __DIR__ . '/../../model/Entity/Categotia.php';

use InvalidArgumentException;
use model\DAO\DAO;
use model\Entity\Categoria;
use model\Entity\Categotia;
use service\Service;

use Exception\NullResultException;


class ServiceCategoriaIMPL implements Service
{
    private DAO $dao;

    public function __construct(DAO $dao)
    {
        $this->dao = $dao;
    }

    public function findById(int $id): object
    {
        if (empty($id) || $id < 1) {
            throw new InvalidArgumentException("Invalid ID.", 400);
        }
        $result = $this->dao->findById($id);
        if (!$result) {
            throw new NullResultException("Record not found.", 404);
        }
        return (object) $result;
    }

    public function findByUniqueSignature(string $signature, ?string $secondSignature = null): object
    {
        if (empty($signature)) {
            throw new InvalidArgumentException("Unique signature cannot be empty.", 400);
        }
        $result = $this->dao->findByUniqueSignature($signature);
        if (!$result) {
            throw new NullResultException("Record not found.", 404);
        }
        return (object) $result;
    }

    public function insert(object $dados, ?array $additionalData = null): int
    {
        if (!$dados instanceof Categoria) {
            throw new InvalidArgumentException("Invalid data type. Expected instance of Categoria.", 500);
        }

       if (empty($dados->getNome())) {
            throw new InvalidArgumentException("Nome is required.", 400);
        }
        return $this->dao->insert($dados);
    }

    public function update(array $dados): bool
    {
        // TODO: Implement update() method.
    }

    public function delete(int $id): bool
    {
        // TODO: Implement delete() method.
    }


}