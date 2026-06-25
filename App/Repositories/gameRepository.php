<?php

    namespace App\Repositories;

    use App\Models\Game;

    class GameRepository {
        private function obterJogos(): array{
            $jogos = [
                new Game (1, 'Minecraft', 'Sandbox', 2011),
                new Game (2, 'Subnautica', 'Sobrevivencia', 2018),
            ];
            return $jogos;
        }

        public function buscarTodos(): array{
            return $this->obterJogos();
        }

        public function buscarPorId(int $id): ?Game {
            $jogos = $this->obterJogos();
        
            foreach($jogos as $jogo){
                $compId = $jogo->getId();
                if($id == $compId){
                    return $jogo;
                }
            }
            return null;
        }
    }
    

?>