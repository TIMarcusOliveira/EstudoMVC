<?php

namespace App\Models;

class Game {
    private int $id; 
    private string $titulo;
    private string $genero;
    private int $ano;

    public function __construct(int $id, string $titulo, string $genero, int $ano){
        $this->id = $id;
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->ano = $ano;
    }

    public function getId(): int{
        return $this->id;
    }
    public function getTitulo(): string{
        return $this->titulo;
    }
    public function getGenero(): string{
        return $this->genero;
    }
    public function getAno(): int{
        return $this->ano;
    }
}

?>