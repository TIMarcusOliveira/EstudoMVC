<?php
    namespace App\Repositories;

    use App\Models\User;

    class UserRepository{


        private function obterUsuarios(): array{
            $users = [
                new User (1, 'Marcus', 18),
                new User (2, 'Samyra', 18),
            ];
            return $users;
        }
        
        public function buscarTodos(): array{
            $users = $this->obterUsuarios(); 
            return $users;
        }

        public function buscarPorId(int $id): ?User{
             $users = $this->obterUsuarios();

            foreach($users as $user){
                $compId = $user->getId(); // cada user conta como um objeto User
                if($id == $compId){
                    return $user;
                }
            }
            return null;
        }

    }
?>