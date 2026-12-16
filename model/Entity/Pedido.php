<?php

namespace model\Entity;


use DateTime;

class Pedido
{
    private ?int $id;
    private ?int $clienteId;
    private ?DateTime $dataPedido;
    private string $status;
    /** @var Pedido_Produto[] */
    private array $itens;

    public function __construct(
        ?int $clienteId = null,
        string $status = 'PENDENTE',
        ?DateTime $dataPedido = null,
        array $itens = [],
        ?int $id = null
    ) {
        $this->id = $id;
        $this->clienteId = $clienteId;
        $this->status = $status;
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

    public function setDataPedido(?DateTime $dataPedido): void
    {
        $this->dataPedido = $dataPedido;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    /**
     * @return Pedido_Produto[]
     */
    public function getItens(): array
    {
        return $this->itens;
    }

    public function setItens(array $itens): void
    {
        $this->itens = $itens;
    }

    public function addItem(Pedido_Produto $item): void
    {
        $this->itens[] = $item;
    }

    public function getSubTotal(): float
    {
        $subTotal = 0.0;
        foreach ($this->itens as $item) {
            $subTotal += $item->getTotal();
        }
        return $subTotal;
    }

    public function getTotal(float $frete = 0.0, float $desconto = 0.0): float
    {
        return max(0.0, ($this->getSubTotal() + $frete) - $desconto);
    }
}