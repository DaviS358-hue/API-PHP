<?php
namespace model\Entity;
class Categoria implements \JsonSerializable
{
    private ?int $id = null;
    private string $nome;

    /**
     * @param $id
     * @param $nome
     */
    public function __construct(?int $id = null, string $nome = "")
    {
        $this->id = $id;
        $this->nome = $nome;
    }


    /**
     * @return mixed
     */
    public function getNome()
    {
        return $this->nome;
    }

    /**
     * @param mixed $nome
     */
    public function setNome($nome): void
    {
        $this->nome = $nome;
    }

    /**
     * @return mixed
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param mixed $id
     */
    public function setId($id): void
    {
        $this->id = $id;
    }

    public function jsonSerialize(): mixed
    {
        // TODO: Implement jsonSerialize() method.
        return [
            'id' => $this->id,
            'nome' => $this->nome
        ];
    }
}