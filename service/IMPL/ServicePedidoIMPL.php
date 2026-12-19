<?php

namespace model\service\IMPL;

use DateTime;
use Exception\NullResultException;
use InvalidArgumentException;
use model\DAO\DAO;
use model\Entity\Pedido;
use service\Service;


class ServicePedidoIMPL implements Service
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




    public function insert(object $dados, ?array $additionalData = null): int
    {
        if (!($dados instanceof Pedido)) {
            throw new InvalidArgumentException("Invalid data type. Expected instance of Pedido.", 500);
        }

        $this->validarCamposObrigatorios($dados);
        $this->validarEFormatarData($dados);
        $this->validarItens($dados->getItens());

        return $this->dao->insert($dados);
    }






    public function findByUniqueSignature(string $signature, ?string $secondSignature = null): object
    {
        return (object) $this->dao->findByUniqueSignature($signature);
    }

    public function update(array $dados): bool
    {
        return false;
    }

    public function delete(int $id): bool
    {
        return false;
    }


    private function validarCamposObrigatorios(Pedido $pedido): void
    {
        if (
            $pedido->getClienteId() === null ||
            $pedido->getDataPedido() === null ||
            $pedido->getTotal() === null ||
            empty($pedido->getItens())
        ) {
            throw new InvalidArgumentException("cliente_id, data_pedido, total e itens são obrigatórios", 400);
        }
    }
    private function validarEFormatarData(Pedido $pedido): void
    {
        $dataRaw = $pedido->getDataPedido();

        // Se já for um objeto DateTime, usa direto; se for string, converte e valida o formato
        if ($dataRaw instanceof DateTime) {
            $dataPedido = $dataRaw;
        } else {
            $dataPedido = DateTime::createFromFormat('Y-m-d H:i:s', $dataRaw)
                ?: DateTime::createFromFormat('Y-m-d', $dataRaw);

            $erros = DateTime::getLastErrors();
            if (!$dataPedido || ($erros && ($erros['warning_count'] > 0 || $erros['error_count'] > 0))) {
                throw new InvalidArgumentException("Formato de data_pedido inválido. Use 'Y-m-d H:i:s' ou 'Y-m-d'", 400);
            }
        }

        if ($dataPedido > new DateTime()) {
            throw new InvalidArgumentException("A data_pedido não pode estar no futuro", 400);
        }

        // Ajuste o setter conforme o tipo esperado pela sua entidade Pedido (string ou DateTime)
        $pedido->setDataPedido($dataPedido->format('Y-m-d H:i:s'));
    }

    private function validarItens(array $itens): void
    {
        foreach ($itens as $item) {
            if (
                !is_array($item) ||
                !isset($item['produto_id']) ||
                !isset($item['quantidade']) ||
                !isset($item['preco_unitario'])
            ) {
                throw new InvalidArgumentException(
                    "Todos os campos do item (produto_id, quantidade, preco_unitario) são obrigatórios",
                    400
                );
            }
        }
    }

}
