<?php

namespace model\Entity;

class Produto implements \JsonSerializable
{
    private ?int $id;
    private string $nome;
    private ?string $descricao;
    private ?int $preco;

    public function __construct(
        string $nome = '',
        ?string $descricao = null,
        ?int $id = null,
        ?int $preco = null
    ) {
        $this->id = $id;
        $this->nome = $nome;
        $this->descricao = $descricao;
        $this->preco = $preco;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getPreco(): ?int
    {
        return $this->preco;
    }

    public function setPreco(?int $preco): void
    {
        $this->preco = $preco;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(?string $descricao): void
    {
        $this->descricao = $descricao;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
        ];
    }
}