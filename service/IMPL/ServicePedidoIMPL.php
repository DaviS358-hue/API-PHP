<?php

namespace model\service\IMPL;

use DateTime;
use Exception\NullResultException;
use InvalidArgumentException;
use model\DAO\DAO;
use service\ServiceOtherTables;


class ServicePedidoIMPL implements ServiceOtherTables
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



    public function insert(array $dados): int
    {
        if (
            !isset($dados['cliente_id']) ||
            !isset($dados['data_pedido']) ||
            !isset($dados['total']) ||
            empty($dados['itens']) ||
            !is_array($dados['itens'])
        ) {
            throw new InvalidArgumentException("cliente_id, data_pedido, total e itens são obrigatórios", 400);
        }

        // Valida e formata a data_pedido (aceita 'Y-m-d H:i:s' ou 'Y-m-d')
        $dataPedido = DateTime::createFromFormat('Y-m-d H:i:s', $dados['data_pedido'])
            ?: DateTime::createFromFormat('Y-m-d', $dados['data_pedido']);

        $erros = DateTime::getLastErrors();
        if (!$dataPedido || ($erros && ($erros['warning_count'] > 0 || $erros['error_count'] > 0))) {
            throw new InvalidArgumentException("Formato de data_pedido inválido. Use 'Y-m-d H:i:s' ou 'Y-m-d'", 400);
        }

        // Verifica se a data está no futuro
        $agora = new DateTime();
        if ($dataPedido > $agora) {
            throw new InvalidArgumentException("A data_pedido não pode estar no futuro", 400);
        }

        // Garante que a data chegue ao DAO no formato padrão do MySQL
        $dados['data_pedido'] = $dataPedido->format('Y-m-d H:i:s');

        foreach ($dados['itens'] as $item) {
            if (
                !isset($item['produto_id']) ||
                !isset($item['quantidade']) ||
                !isset($item['preco_unitario'])
            ) {
                throw new InvalidArgumentException("Todos os campos do item (produto_id, quantidade, preco_unitario) são obrigatórios", 400);
            }
        }

        return $this->dao->insert($dados);
    }

    //métodos update, delete e gindByNome não são implementados, pois não faz sentido atualizar ou deletar pedidos já realizados
    public function findByNome(string $nome): object
    {
       return (object) $this->dao->findByNome($nome);
    }

    public function update(array $dados): bool
    {
        return false;
    }

    public function delete(int $id): bool
    {
        return false;
    }
}
