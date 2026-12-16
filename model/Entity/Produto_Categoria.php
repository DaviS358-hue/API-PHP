<?php

namespace model\Entity;

class Produto_Categoria
{
    private ?int $produtoId;
    private ?int $categoriaId;

    public function __construct(
        ?int $produtoId = null,
        ?int $categoriaId = null
    ) {
        $this->produtoId = $produtoId;
        $this->categoriaId = $categoriaId;
    }

    public function getProdutoId(): ?int
    {
        return $this->produtoId;
    }

    public function setProdutoId(?int $produtoId): void
    {
        $this->produtoId = $produtoId;
    }

    public function getCategoriaId(): ?int
    {
        return $this->categoriaId;
    }

    public function setCategoriaId(?int $categoriaId): void
    {
        $this->categoriaId = $categoriaId;
    }
}