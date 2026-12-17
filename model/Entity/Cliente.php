<?php

namespace model\Entity;

use JsonSerializable;

class Cliente implements JsonSerializable
{
    private ?int $id;
    private string $nome;
    private string $email;
    private string $senha;
    private ?string $cidade;
    private ?string $estado;
    private ?string $telefone;

    public function __construct(
        string $nome = '',
        string $email = '',
        string $senha = '',
        ?string $cidade = null,
        ?string $estado = null,
        ?string $telefone = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->senha = $senha;
        $this->nome = $nome;
        $this->email = $email;
        $this->cidade = $cidade;
        $this->estado = $estado;
        $this->telefone = $telefone;
    }




    public function getSenha(): string
    {
        return $this->senha;
    }

    public function setSenha(string $senha): void
    {
        $this->senha = $senha;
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

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}