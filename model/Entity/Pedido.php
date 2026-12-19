<?php

namespace model\Entity;


use DateTime;

class Pedido implements \JsonSerializable
{
    private ?int $id;
    private ?int $clienteId;
    private ?DateTime $dataPedido;



    private array $itens = [];

    public function __construct(
        ?int $clienteId = null,
        ?DateTime $dataPedido = null,
        array $itens = [],
        ?int $id = null
    ) {
        $this->id = $id;
        $this->clienteId = $clienteId;
        $this->dataPedido = $dataPedido;
        $this->itens = $itens;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getClienteId(): ?int
    {
        return $this->clienteId;
    }

    public function setClienteId(?int $clienteId): void
    {
        $this->clienteId = $clienteId;
    }

    public function getDataPedido(): ?DateTime
    {
        return $this->dataPedido;
    }

    public function setDataPedido(String $dataPedido): void
    {
        $this->dataPedido = new DateTime($dataPedido);
    }


    public function getItens(): array
    {
        return $this->itens;
    }

    public function setItens(array $itens): void
    {
        if (array_is_list($itens)) {
            $this->itens = array_merge($this->itens, $itens);
        } else {
            $this->itens[] = $itens;
        }
    }






    public function getTotal(): float
    {
        $total = 0.0;
        foreach ($this->itens as $item) {
            $total += $item['quantidade'] * $item['preco_unitario'];
        }
        return $total;
    }



    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'clienteId' => $this->clienteId,
            'dataPedido' => $this->dataPedido ? $this->dataPedido->format('Y-m-d H:i:s') : null,
            'produtos' => $this->Produto,
            'total' => $this->getTotal(),
        ];
    }
}