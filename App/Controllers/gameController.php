<?php
    namespace App\Controllers;
    use App\Repositories\GameRepository;

    class GameController extends baseController{
        private GameRepository $repo;

        public function __construct(){
            $this->repo = new GameRepository;
        }
        
        public function listarGames(){
            $games = $this->repo->buscarTodos();
            $this->render("games/lista", ["games" => $games]);
        }

        public function listarGamePorId(array $params){
            $id = $params['id'];
            $buscaId = $this->repo->buscarPorId($id);
            if ($buscaId == null){
                echo "id inválido";
                return;
            }
            $this->render("games/buscaId", ["buscaId" => $buscaId]);
        }
    }
?>