<?php
    namespace App\Controllers;
    use App\Repositories\UserRepository;    
    
    // herda BaseController (tem acesso direto aos metodos)
    class UserController extends BaseController{
        
        private UserRepository $repo;

        public function __construct(){
            $this->repo = new UserRepository;
        }

        public function listarUsers(){
            $users = $this->repo->buscarTodos();

            $this->render(
                "users/lista", 
                ["users" => $users],
                );
        }

        public function listarUserPorId(array $params){
            $id = $params['id'];

            $buscaId = $this->repo->buscarPorId($id);
            if ($buscaId == null){
                echo "id inválido";
                return;
            }
            $this->render("users/buscaId", ["buscaId" => $buscaId]);
        }
    }
   



?>