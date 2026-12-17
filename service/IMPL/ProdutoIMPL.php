<?php

namespace model\service\IMPL;

use Exception\NullResultException;
use InvalidArgumentException;
use model\DAO\DAO;
use model\Entity\Produto;
use service\ServiceOtherTables;

class ProdutoIMPL implements ServiceOtherTables
{
    private DAO $DAOOtherTables;

    /**
     * @param DAO $DAOOtherTables
     */
    public function __construct(DAO $DAOOtherTables)
    {
        $this->DAOOtherTables = $DAOOtherTables;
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
        $result = $this->DAOOtherTables->findById($id);
        if (!$result) {
            throw new NullResultException("Record not found.",404);
        }
        return (object) $result;
    }

    public function findByNome(string $nome): object
    {
        if (empty($nome)) {
            throw new InvalidArgumentException("Nome cannot be empty.",400);
        }
        $result = $this->DAOOtherTables->findByUniqueSignature($nome);
        if (!$result) {
            throw new NullResultException("Record not found.",404);
        }
        return (object) $result;
    }

    /**
     * @param array $dados
     * @return int
     */
    public function insert(array $dados): int
    {
        if (empty($dados['nome']) || empty($dados['preco']) || empty($dados['descricao']|| empty($dados['idCategoria']))) {
            throw new InvalidArgumentException("All fields are required.",400);
        }
        return $this->DAOOtherTables->insert($dados);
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
        if (!$this->DAOOtherTables->delete($id)) {
            throw new NullResultException("Record not found.",404);
        }

        return true;
    }


}