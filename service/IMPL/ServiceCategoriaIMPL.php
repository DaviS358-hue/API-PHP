<?php

namespace model\service\IMPL;
require_once __DIR__ . '/../../model/Entity/Categotia.php';

use InvalidArgumentException;
use model\DAO\DAO;
use model\Entity\Categotia;
use service\ServiceOtherTables;

use Exception\NullResultException;


class ServiceCategoriaIMPL implements ServiceOtherTables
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

    public function findByNome(string $nome): object
    {
        if (empty($nome)) {
            throw new InvalidArgumentException("Nome cannot be empty.", 400);
        }
        $result = $this->dao->findByUniqueSignature($nome);
        if (!$result) {
            throw new NullResultException("Record not found.", 404);
        }
        return (object) $result;
    }

    public function insert(array $dados): int
    {
       if (empty($dados['nome'])) {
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