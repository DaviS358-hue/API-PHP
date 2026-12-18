<?php

namespace model\Entity;


use DateTime;

class Pedido implements \JsonSerializable
{
    private ?int $id;
    private ?int $clienteId;
    private ?DateTime $dataPedido;


    /** @var Produto[] */
    private array $Produto;

    public function __construct(
        ?int $clienteId = null,
        ?DateTime $dataPedido = null,
        array $Produto = [],
        ?int $id = null
    ) {
        $this->id = $id;
        $this->clienteId = $clienteId;
        $this->dataPedido = $dataPedido;
        $this->Produto = $Produto;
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

    public function setDataPedido(?DateTime $dataPedido): void
    {
        $this->dataPedido = $dataPedido;
    }

    /**
     * @return Produto[]
     */
    public function getProduto(): array
    {
        return $this->Produto;
    }

    public function setProduto(array $Produto): void
    {
        $this->Produto = $Produto;
    }

    public function addItem(Produto $item): void
    {
        $this->Produto[] = $item;
    }

    public function total(): float
    {
        $total = 0.0;
        foreach ($this->Produto as $item) {
            $total += $item->getPreco();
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
            'total' => $this->total(),
        ];
    }
}