<?php

namespace model\Entity;

class Pedido_Produto
{
    private ?int $pedidoId;
    private ?int $produtoId;
    private ?int $clienteId;
    private ?DateTime $data;
    private int $quantidade;
    private float $precoUnitario;

    public function __construct(
        ?int $pedidoId = null,
        ?int $produtoId = null,
        ?int $clienteId = null,
        ?DateTime $data = null,
        int $quantidade = 1,
        float $precoUnitario = 0.0
    ) {
        $this->pedidoId = $pedidoId;
        $this->produtoId = $produtoId;
        $this->clienteId = $clienteId;
        $this->data = $data;
        $this->quantidade = $quantidade;
        $this->precoUnitario = $precoUnitario;
    }

    public function getPedidoId(): ?int
    {
        return $this->pedidoId;
    }

    public function setPedidoId(?int $pedidoId): void
    {
        $this->pedidoId = $pedidoId;
    }

    public function getProdutoId(): ?int
    {
        return $this->produtoId;
    }

    public function setProdutoId(?int $produtoId): void
    {
        $this->produtoId = $produtoId;
    }

    public function getQuantidade(): int
    {
        return $this->quantidade;
    }

    public function setQuantidade(int $quantidade): void
    {
        $this->quantidade = $quantidade;
    }

    public function getPrecoUnitario(): float
    {
        return $this->precoUnitario;
    }

    public function setPrecoUnitario(float $precoUnitario): void
    {
        $this->precoUnitario = $precoUnitario;
    }

    public function getTotal(): float
    {
        return $this->quantidade * $this->precoUnitario;
    }

    public function getClienteId(): ?int
    {
        return $this->clienteId;
    }

    public function setClienteId(?int $clienteId): void
    {
        $this->clienteId = $clienteId;
    }

    public function getData(): ?DateTime
    {
        return $this->data;
    }

    public function setData(?DateTime $data): void
    {
        $this->data = $data;
    }


}