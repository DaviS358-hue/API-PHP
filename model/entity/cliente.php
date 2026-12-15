<?php

namespace Entity;

use JsonSerializable;

class Cliente implements JsonSerializable
{
    private ?int $id;
    private string $nome;
    private string $email;
    private ?string $cidade;
    private ?string $estado;
    private ?string $telefone;

    public function __construct(
        string $nome = '',
        string $email = '',
        ?string $cidade = null,
        ?string $estado = null,
        ?string $telefone = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->cidade = $cidade;
        $this->estado = $estado;
        $this->telefone = $telefone;
    }

    // Facilita transformar uma linha do PDO::FETCH_ASSOC ou o JSON do POST/PUT em objeto Cliente
    public static function fromArray(array $dados): self
    {
        return new self(
            $dados['nome'] ?? '',
            $dados['email'] ?? '',
            $dados['cidade'] ?? null,
            $dados['estado'] ?? null,
            $dados['telefone'] ?? null,
            isset($dados['id']) ? (int) $dados['id'] : null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getCidade(): ?string
    {
        return $this->cidade;
    }

    public function setCidade(?string $cidade): void
    {
        $this->cidade = $cidade;
    }

    public function getEstado(): ?string
    {
        return $this->estado;
    }

    public function setEstado(?string $estado): void
    {
        $this->estado = $estado;
    }

    public function getTelefone(): ?string
    {
        return $this->telefone;
    }

    public function setTelefone(?string $telefone): void
    {
        $this->telefone = $telefone;
    }

    // Permite passar o objeto Cliente direto no json_encode() no Controller
    public function jsonSerialize(): array
    {
        return [
            'id'       => $this->id,
            'nome'     => $this->nome,
            'email'    => $this->email,
            'cidade'   => $this->cidade,
            'estado'   => $this->estado,
            'telefone' => $this->telefone,
        ];
    }
}