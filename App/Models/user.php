<?php

namespace App\Models;

class User {
    
    private int $id;
    private string $nome;
    private int $idade;

    public function __construct(int $id, string $nome, int $idade){
        $this->id = $id;
        $this->nome = $nome;
        $this->idade= $idade;
    }

    public function getId(): int{
        return $this->id;
    }
    public function getNome(): string{
        return $this->nome;
    }
    public function getIdade(): int{
        return $this->idade;
    }


}
?>