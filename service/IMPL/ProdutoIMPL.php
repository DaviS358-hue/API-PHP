<?php

namespace model\service\IMPL;

use Exception\NullResultException;
use InvalidArgumentException;
use model\DAO\DAO;
use model\Entity\Produto;
use service\Service;

class ProdutoIMPL implements Service
{
    private DAO $DAO;

    /**
     * @param DAO $DAO
     */
    public function __construct(DAO $DAO)
    {
        $this->DAO = $DAO;
    }



    /**
     * @param int $id
     * @return object
     */
    public function findById(int $id): object
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("Invalid ID.",400);
        }
        $result = $this->DAO->findById($id);
        if (!$result) {
            throw new NullResultException("Record not found.",404);
        }
        return (object) $result;
    }

    public function findByUniqueSignature(string $signature, ?string $secondSignature = null): object
    {
        if (empty($signature)) {
            throw new InvalidArgumentException("Unique signature cannot be empty.",400);
        }
        $result = $this->DAO->findByUniqueSignature($signature);
        if (!$result) {
            throw new NullResultException("Record not found.",404);
        }
        return (object) $result;
    }

    /**
     * @param object $dados
     * @param array|null $additionalData
     * @return int
     */
    public function insert( object $dados, ?array $additionalData = null,): int
    {
        if (!$dados instanceof Produto) {
            throw new InvalidArgumentException("Invalid data type. Expected instance of Produto.",500);
        }

        if (empty($dados->getNome()) || empty($dados->getPreco()) || empty($dados->getDescricao()) || empty($additionalData['categoria_id'])) {
            throw new InvalidArgumentException("All fields are required.",400);
        }
        return $this->DAO->insert($dados, $additionalData);
    }

    public function update(array $dados): bool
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
        if (!$this->DAO->delete($id)) {
            throw new NullResultException("Record not found.",404);
        }

        return true;
    }


}