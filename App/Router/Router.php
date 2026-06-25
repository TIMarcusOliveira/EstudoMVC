<?php
    namespace App\Router;

    

    class Router{

        private array $rotas = [];

        // função de criação de rotas
        public function addRoute(string $verb, string $route, array $action){
            
            $this->rotas[$verb][$route] = $action;
            
        }


        private function matchRota(string $rota){
            foreach($this->rotas[$_SERVER['REQUEST_METHOD']] as $key => $value){
                // tem a key (da lista de rotas validas) em partes
                $listaExploded = explode("/", $key);
                // tem a rota (q o user acessou) em partes
                $rotaExploded = explode("/", trim($rota, "/"));

                if(sizeof($listaExploded) == sizeof($rotaExploded)){
                    $match = true;
                    $params = [];
                    for($i = 0; $i < sizeof($listaExploded); $i++){
                        
                        if(str_starts_with($listaExploded[$i], "{") && str_ends_with($listaExploded[$i], "}")){
                            
                            $nameParam = str_replace(['{', '}'], ['', ''], $listaExploded[$i]); 
                            $params[$nameParam] = $rotaExploded[$i];

                        }elseif ($listaExploded[$i] != $rotaExploded[$i]){
                            $match = false;
                            break;
                        }

                    }
                    if($match){
                        return[
                                "route" => $this->rotas[$_SERVER['REQUEST_METHOD']][$key],
                                "params" => $params,
                            ];
                    }
                }
            }
            return null;
        }

        public function execute(){
            $rota = $_SERVER['REQUEST_URI'];
            $verb = $_SERVER['REQUEST_METHOD'];

            if(!isset($this->rotas[$verb])){
                http_response_code(405);
                die("Método inválido");
            }

            $match = $this->matchRota($rota);

            if($match == null){
                http_response_code(404);
                die("Rota inválida");
            }

            $params = $match['params'];
            // se for explode, as informações todas viram string, 
            // so funcionava pq ele só passa 1 param ate agr

            // ['route'][0]  = controller
            // ['route'][1]  = method

            $controllerClass = $match['route'][0];
            $controller = new $controllerClass();
            $method = $match['route'][1];

            if(empty($params)){
                $controller->$method();

            } else {                
                $controller->$method($params);
            }
        }
    }

?>